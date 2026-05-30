<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /* ================= REGISTER ================= */

    public function register(Request $req)
    {
        $data = $req->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'customer'
        ]);

        return response()->json([
            'token' => $user->createToken('customer_token')->plainTextToken,
            'user' => $user
        ]);
    }


    /* ================= LOGIN ================= */

    public function login(Request $req)
    {
        $data = $req->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'msg' => 'Invalid credentials'
            ], 401);
        }

        // 🔥 revoke old tokens (optional but recommended)
        $user->tokens()->delete();

        return response()->json([
            'token' => $user->createToken($user->role . '_token')->plainTextToken,
            'user' => $user
        ]);
    }


    /* ================= LOGOUT ================= */

    public function logout(Request $req)
    {
        $req->user()->currentAccessToken()->delete();

        return response()->json([
            'msg' => 'Logged out successfully'
        ]);
    }
}
