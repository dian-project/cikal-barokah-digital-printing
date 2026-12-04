<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Admin;
use App\Models\ApiToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // REGISTER USER
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:user',
        ]);

        if (Admin::where('email', $validated['email'])->exists()) {
            return response()->json([
                'message' => 'Email sudah digunakan.',
            ], 422);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'password' => $validated['password'],
            'role' => 'user',
        ]);

        // Membuat token manual
        $plainToken = bin2hex(random_bytes(32));

        ApiToken::create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addDays(30),
        ]);

        return response()->json([
            'message' => 'Pendaftaran User berhasil.',
            'role' => $user->role,
            'user' => $user,
            'token' => $plainToken,
            'token_type' => 'Bearer',
        ], 201);
    }

    // LOGIN USER DAN ADMIN
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Periksa akun Administrator
        $admin = Admin::where('email', $validated['email'])->first();

        if ($admin && Hash::check($validated['password'], $admin->password)) {

            $plainToken = bin2hex(random_bytes(32));

            ApiToken::create([
                'admin_id' => $admin->id,
                'token_hash' => hash('sha256', $plainToken),
                'expires_at' => now()->addDays(30),
            ]);

            return response()->json([
                'message' => 'Login Administrator berhasil.',
                'role' => $admin->role,
                'user' => $admin,
                'token' => $plainToken,
                'token_type' => 'Bearer',
            ]);
        }

        // Periksa akun User
        $user = User::where('email', $validated['email'])->first();

        if ($user && Hash::check($validated['password'], $user->password)) {

            $plainToken = bin2hex(random_bytes(32));

            ApiToken::create([
                'user_id' => $user->id,
                'token_hash' => hash('sha256', $plainToken),
                'expires_at' => now()->addDays(30),
            ]);

            return response()->json([
                'message' => 'Login User berhasil.',
                'role' => $user->role,
                'user' => $user,
                'token' => $plainToken,
                'token_type' => 'Bearer',
            ]);
        }

        return response()->json([
            'message' => 'Email atau password salah.',
        ], 401);
    }

    // INFORMASI AKUN YANG LOGIN
    public function me(Request $request)
    {
        $account = $request->user();

        return response()->json([
            'message' => 'Data akun berhasil ditemukan.',
            'role' => $account->role,
            'user' => $account,
        ]);
    }

    // LOGOUT
    public function logout(Request $request)
    {
        $plainToken = $request->bearerToken();

        ApiToken::where(
            'token_hash',
            hash('sha256', $plainToken)
        )->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }
}
