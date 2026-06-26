<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::select('id', 'email', 'username', 'phone', 'role', 'allowed_batches', 'full_name', 'profile_photo', 'is_approved', 'created_at', 'updated_at')->get();

        return response()->json(['success' => true, 'message' => 'Users fetched successfully', 'data' => $users]);
    }

    public function approve($userId)
    {
        $user = User::find($userId);
        if (!$user) return response()->json(['success' => false, 'message' => 'User not found'], 404);

        $user->is_approved = !$user->is_approved;
        $user->save();

        return response()->json(['success' => true, 'message' => 'User approval status updated', 'data' => $user->without('password')]);
    }

    public function updateRole(Request $request, $userId)
    {
        $request->validate(['role' => 'required|in:superadmin,admin,moderator,member,user']);

        $user = User::find($userId);
        if (!$user) return response()->json(['success' => false, 'message' => 'User not found'], 404);

        $user->role = $request->role;
        $user->save();

        return response()->json(['success' => true, 'message' => 'User role updated', 'data' => $user->without('password')]);
    }

    public function destroy($userId)
    {
        $user = User::find($userId);
        if (!$user) return response()->json(['success' => false, 'message' => 'User not found'], 404);

        $user->delete();
        return response()->json(['success' => true, 'message' => 'User deleted successfully']);
    }
}
