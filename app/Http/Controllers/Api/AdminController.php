<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // Menampilkan semua data Admin
    public function index()
    {
        return response()->json([
            'message' => 'Data Admin berhasil ditampilkan.',
            'data' => Admin::select(
                'id', 'name', 'email', 'role', 'created_at'
            )->get()
        ]);
    }

    // Menambahkan Admin
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $admin = Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
        ]);

        return response()->json([
            'message' => 'Admin berhasil ditambahkan.',
            'data' => $admin->only([
                'id', 'name', 'email', 'role'
            ])
        ], 201);
    }

    // Mengubah data Admin
    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('admins', 'email')->ignore($admin->id),
                Rule::unique('users', 'email'),
            ],
            'password' => 'nullable|string|min:8',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $admin->update($validated);

        return response()->json([
            'message' => 'Data Admin berhasil diperbarui.',
            'data' => $admin->only([
                'id', 'name', 'email', 'role'
            ])
        ]);
    }

    
    // Menghapus Admin
    public function destroy($id)
    {
    $admin = Admin::findOrFail($id);

    // Mengambil identitas Admin dari API atau Session Web
    $currentAdmin = request()->attributes->get('api_account');

    $currentAdminId = $currentAdmin
        ? $currentAdmin->id
        : (request()->hasSession()
            ? request()->session()->get('admin_id')
            : null);

    // Mencegah Admin menghapus akunnya sendiri
    if ($currentAdminId && $currentAdminId == $admin->id) {
        return response()->json([
            'message' => 'Anda tidak dapat menghapus akun sendiri.'
        ], 403);
    }

    // Mencegah penghapusan Admin terakhir
    if (Admin::count() <= 1) {
        return response()->json([
            'message' => 'Admin terakhir tidak boleh dihapus.'
        ], 403);
    }

    $admin->delete();

    return response()->json([
        'message' => 'Admin berhasil dihapus.'
    ]);
    }


}
