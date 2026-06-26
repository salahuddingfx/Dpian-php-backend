<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'username' => 'nullable|string|min:3|unique:users',
            'phone' => 'nullable|string|min:5|unique:users',
        ]);

        $user = User::create([
            'email' => $request->email,
            'username' => $request->username,
            'phone' => $request->phone,
            'password' => $request->password,
            'is_approved' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Registration successful',
            'data' => ['email' => $user->email],
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('email', strtolower($request->identifier))
            ->orWhere('username', strtolower($request->identifier))
            ->orWhere('phone', $request->identifier)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials',
            ], 400);
        }

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'username' => $user->username,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'fullName' => $user->full_name ?? '',
                    'profilePhoto' => $user->profile_photo ?? '',
                ],
                'accessToken' => $token,
            ],
        ]);
    }

    public function logout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return response()->json([
            'success' => true,
            'message' => 'Logout successful',
        ]);
    }

    public function getMe(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'message' => 'User detail retrieved successfully',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'username' => $user->username,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'fullName' => $user->full_name ?? '',
                    'profilePhoto' => $user->profile_photo ?? '',
                ],
            ],
        ]);
    }

    public function updateMe(Request $request)
    {
        $user = $request->user();
        $data = $request->only(['email', 'username', 'phone', 'full_name']);

        if ($request->hasFile('profilePhoto')) {
            $this->deleteFile($user->profile_photo);
            $data['profile_photo'] = $this->uploadFile($request->file('profilePhoto'), 'users');
        }

        if (isset($data['email']) && $data['email'] !== $user->email) {
            if (User::where('email', $data['email'])->where('id', '!=', $user->id)->exists()) {
                return response()->json(['success' => false, 'message' => 'Email already registered'], 400);
            }
        }
        if (isset($data['username']) && $data['username'] !== $user->username) {
            if (User::where('username', $data['username'])->where('id', '!=', $user->id)->exists()) {
                return response()->json(['success' => false, 'message' => 'Username already taken'], 400);
            }
        }
        if (isset($data['phone']) && $data['phone'] !== $user->phone) {
            if (User::where('phone', $data['phone'])->where('id', '!=', $user->id)->exists()) {
                return response()->json(['success' => false, 'message' => 'Phone already registered'], 400);
            }
        }

        if ($request->password) {
            $user->password = $request->password;
        }

        $user->fill($data);
        $user->save();

        // Sync to member profile
        $member = $user->member;
        if ($member) {
            $member->email = $user->email;
            $member->phone = $user->phone ?? '';
            if ($user->full_name) {
                $member->name = array_merge($member->name ?? [], ['en' => $user->full_name]);
            }
            if ($user->profile_photo) {
                $member->profile_photo = $user->profile_photo;
            }
            $member->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'username' => $user->username,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'fullName' => $user->full_name ?? '',
                    'profilePhoto' => $user->profile_photo ?? '',
                ],
            ],
        ]);
    }
}
