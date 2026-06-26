<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\FileUploadTrait;
use App\Models\Committee;
use Illuminate\Http\Request;

class CommitteeController extends Controller
{
    use FileUploadTrait;

    public function index(Request $request)
    {
        $query = Committee::where('is_active', true);
        if ($request->type) $query->where('type', $request->type);

        $list = $query->orderBy('priority')->orderBy('created_at')->get();
        return response()->json(['success' => true, 'message' => 'Committee members retrieved', 'data' => $list]);
    }

    public function show($committeeId)
    {
        $committee = Committee::where('slug', strtolower(trim($committeeId)))
            ->orWhere('id', $committeeId)->first();

        if (!$committee) return response()->json(['success' => false, 'message' => 'Committee member not found'], 404);
        return response()->json(['success' => true, 'message' => 'Committee member details', 'data' => $committee]);
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (is_string($data['name'] ?? null)) $data['name'] = json_decode($data['name'], true);
        if (is_string($data['role'] ?? null)) $data['role'] = json_decode($data['role'], true);
        if (is_string($data['social_links'] ?? null)) $data['social_links'] = json_decode($data['social_links'], true);

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadFile($request->file('image'), 'committees');
        }
        if ($request->hasFile('bannerPhoto')) {
            $data['banner_photo'] = $this->uploadFile($request->file('bannerPhoto'), 'committees/banners');
        }

        $committee = Committee::create($data);
        return response()->json(['success' => true, 'message' => 'Committee member created', 'data' => $committee], 201);
    }

    public function update(Request $request, $committeeId)
    {
        $committee = Committee::find($committeeId);
        if (!$committee) return response()->json(['success' => false, 'message' => 'Committee member not found'], 404);

        $data = $request->all();
        if (is_string($data['name'] ?? null)) $data['name'] = json_decode($data['name'], true);
        if (is_string($data['role'] ?? null)) $data['role'] = json_decode($data['role'], true);
        if (is_string($data['social_links'] ?? null)) $data['social_links'] = json_decode($data['social_links'], true);

        if ($request->hasFile('image')) {
            $this->deleteFile($committee->image);
            $data['image'] = $this->uploadFile($request->file('image'), 'committees');
        }
        if ($request->hasFile('bannerPhoto')) {
            $this->deleteFile($committee->banner_photo);
            $data['banner_photo'] = $this->uploadFile($request->file('bannerPhoto'), 'committees/banners');
        }

        $committee->fill($data);
        $committee->save();

        return response()->json(['success' => true, 'message' => 'Committee member updated', 'data' => $committee]);
    }

    public function destroy($committeeId)
    {
        $committee = Committee::find($committeeId);
        if (!$committee) return response()->json(['success' => false, 'message' => 'Committee member not found'], 404);

        $committee->delete();
        return response()->json(['success' => true, 'message' => 'Committee member deleted']);
    }
}
