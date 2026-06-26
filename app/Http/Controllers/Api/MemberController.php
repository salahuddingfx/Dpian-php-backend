<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\FileUploadTrait;
use App\Models\Member;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    use FileUploadTrait;

    public function index(Request $request)
    {
        $query = Member::where('is_approved', true);

        if ($request->batch) $query->where('batch', $request->batch);
        if ($request->psc_batch) $query->where('psc_batch', $request->psc_batch);
        if ($request->blood_group) $query->where('blood_group', $request->blood_group);
        if ($request->profession) $query->where('profession', 'LIKE', "%{$request->profession}%");
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('email', 'LIKE', "%{$request->search}%")
                  ->orWhere('phone', 'LIKE', "%{$request->search}%");
            });
        }

        $total = $query->count();
        $limit = $request->get('limit', 10);
        $skip = ($request->get('page', 1) - 1) * $limit;

        $members = $query->with('user:id,username')->latest()->skip($skip)->limit($limit)->get();

        return response()->json([
            'success' => true,
            'message' => 'Members retrieved successfully',
            'data' => compact('members', 'total', 'limit'),
        ]);
    }

    public function show($memberId)
    {
        $member = Member::where('slug', strtolower(trim($memberId)))
            ->orWhere('id', $memberId)
            ->with('user:id,username')
            ->first();

        if (!$member) return response()->json(['success' => false, 'message' => 'Member not found'], 404);

        return response()->json(['success' => true, 'message' => 'Member details retrieved', 'data' => $member]);
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (is_string($data['name'] ?? null)) $data['name'] = json_decode($data['name'], true);
        if (is_string($data['bio'] ?? null)) $data['bio'] = json_decode($data['bio'], true);
        if (is_string($data['social_links'] ?? null)) $data['social_links'] = json_decode($data['social_links'], true);

        if ($request->hasFile('profilePhoto')) {
            $data['profile_photo'] = $this->uploadFile($request->file('profilePhoto'), 'members');
        }

        $member = Member::create($data);

        return response()->json(['success' => true, 'message' => 'Member profile submitted for approval', 'data' => $member], 201);
    }

    public function pending(Request $request)
    {
        $query = Member::where('is_approved', false);

        if ($request->user()->role === 'moderator' && !empty($request->user()->allowed_batches)) {
            $query->whereIn('batch', $request->user()->allowed_batches);
        }

        return response()->json(['success' => true, 'message' => 'Pending members fetched', 'data' => $query->get()]);
    }

    public function approve($memberId, Request $request)
    {
        $member = Member::find($memberId);
        if (!$member) return response()->json(['success' => false, 'message' => 'Member not found'], 404);

        $member->is_approved = !$member->is_approved;
        $member->save();

        AuditLog::create([
            'action' => $member->is_approved ? 'MEMBER_APPROVED' : 'MEMBER_SUSPENDED',
            'admin_id' => $request->user()->id,
            'details' => ['memberId' => $member->id, 'name' => $member->name['en'] ?? '', 'batch' => $member->batch],
            'ip_address' => $request->ip(),
        ]);

        return response()->json(['success' => true, 'message' => 'Member ' . ($member->is_approved ? 'approved' : 'suspended') . ' successfully', 'data' => $member]);
    }

    public function destroy($memberId, Request $request)
    {
        $member = Member::find($memberId);
        if (!$member) return response()->json(['success' => false, 'message' => 'Member not found'], 404);

        AuditLog::create([
            'action' => 'MEMBER_DELETED',
            'admin_id' => $request->user()->id,
            'details' => ['memberId' => $member->id, 'name' => $member->name['en'] ?? '', 'batch' => $member->batch],
            'ip_address' => $request->ip(),
        ]);

        $member->delete();
        return response()->json(['success' => true, 'message' => 'Member deleted successfully']);
    }

    public function myProfile(Request $request)
    {
        $member = Member::where('user_id', $request->user()->id)->first();
        return response()->json(['success' => true, 'message' => 'Profile retrieved', 'data' => $member]);
    }

    public function updateMyProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->all();
        $data['user_id'] = $user->id;
        $data['email'] = $user->email;

        if (is_string($data['name'] ?? null)) $data['name'] = json_decode($data['name'], true);
        if (is_string($data['bio'] ?? null)) $data['bio'] = json_decode($data['bio'], true);
        if (is_string($data['social_links'] ?? null)) $data['social_links'] = json_decode($data['social_links'], true);

        if ($request->hasFile('profilePhoto')) {
            $data['profile_photo'] = $this->uploadFile($request->file('profilePhoto'), 'members');
        }
        if ($request->hasFile('bannerPhoto')) {
            $data['banner_photo'] = $this->uploadFile($request->file('bannerPhoto'), 'members/banners');
        }

        $isSpecialRole = in_array($user->role, ['superadmin', 'admin', 'moderator']);
        if ($isSpecialRole) $data['is_approved'] = true;

        $member = Member::where('user_id', $user->id)->first();
        if (!$member) {
            $data['user_id'] = $user->id;
            $member = Member::create($data);
        } else {
            $member->fill($data);
            $member->save();
        }

        if ($user->role === 'user') {
            $user->role = 'member';
            $user->save();
        }

        if (isset($data['phone']) && $data['phone'] !== $user->phone) {
            if (User::where('phone', $data['phone'])->where('id', '!=', $user->id)->exists()) {
                return response()->json(['success' => false, 'message' => 'Phone already registered'], 400);
            }
            $user->phone = $data['phone'];
            $user->save();
        }

        return response()->json(['success' => true, 'message' => 'Profile updated successfully', 'data' => $member]);
    }

    public function myIdCard(Request $request)
    {
        $member = Member::where('user_id', $request->user()->id)->first();
        if (!$member) return response()->json(['success' => false, 'message' => 'Member profile not found'], 404);

        return response()->json([
            'success' => true,
            'message' => 'ID Card data retrieved',
            'data' => [
                'member' => [
                    'id' => $member->id,
                    'name' => $member->name,
                    'batch' => $member->batch,
                    'psc_batch' => $member->psc_batch,
                    'profilePhoto' => $member->profile_photo,
                    'profession' => $member->profession,
                    'bloodGroup' => $member->blood_group,
                    'gender' => $member->gender,
                    'isApproved' => $member->is_approved,
                ],
            ],
        ]);
    }

    public function allAdmin(Request $request)
    {
        $query = Member::with('user:id,username');

        if ($request->user()->role === 'moderator' && !empty($request->user()->allowed_batches)) {
            $query->whereIn('batch', $request->user()->allowed_batches);
        }

        $members = $query->latest()->get();
        return response()->json(['success' => true, 'message' => 'All members for admin', 'data' => $members]);
    }
}
