<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Menampilkan semua data User
    public function index()
    {
        return response()->json([
            'message' => 'Data User berhasil ditampilkan.',
            'data' => User::select(
                'id', 'name', 'email', 'phone', 'address', 'role', 'created_at'
            )->get()
        ]);
    }

    // Menambahkan User
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|unique:admins,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            ...$validated,
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        return response()->json([
            'message' => 'User berhasil ditambahkan.',
            'data' => $user->only([
                'id', 'name', 'email', 'phone', 'address', 'role'
            ])
        ], 201);
    }

    // Mengubah data User
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required', 'email',
                Rule::unique('users', 'email')->ignore($user->id),
                Rule::unique('admins', 'email'),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'password' => 'nullable|string|min:8',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'message' => 'Data User berhasil diperbarui.',
            'data' => $user->only([
                'id', 'name', 'email', 'phone', 'address', 'role'
            ])
        ]);
    }

    // Menghapus User
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'message' => 'User berhasil dihapus.'
        ]);
    }
}
