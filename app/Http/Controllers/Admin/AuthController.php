<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\ApiToken;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        // Membuat API Token khusus sesi Admin
        $plainToken = bin2hex(random_bytes(32));

        ApiToken::create([
            'admin_id' => $admin->id,
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addDays(30),
        ]);

        $request->session()->put([
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
            'api_token' => $plainToken,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Login berhasil. Selamat datang!');
    }

    public function logout(Request $request)
    {
        // Mencabut API Token sesi Admin
        $plainToken = $request->session()->get('api_token');

        if ($plainToken) {
            ApiToken::where(
                'token_hash',
                hash('sha256', $plainToken)
            )->delete();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}
