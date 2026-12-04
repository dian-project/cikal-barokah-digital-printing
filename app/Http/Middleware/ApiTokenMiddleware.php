<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        if (!$plainToken) {
            return response()->json([
                'message' => 'Token tidak ditemukan.',
            ], 401);
        }

        $token = ApiToken::where(
            'token_hash',
            hash('sha256', $plainToken)
        )->first();

        if (!$token) {
            return response()->json([
                'message' => 'Token tidak valid.',
            ], 401);
        }

        if ($token->expires_at && $token->expires_at->isPast()) {
            $token->delete();

            return response()->json([
                'message' => 'Token sudah kedaluwarsa.',
            ], 401);
        }

        // Menentukan akun pemilik token
        $account = $token->user_id
            ? $token->user
            : $token->admin;

        if (!$account) {
            return response()->json([
                'message' => 'Akun pemilik token tidak ditemukan.',
            ], 401);
        }

        // Menyimpan informasi akun pada Request
        $request->attributes->set('api_account', $account);
        $request->attributes->set('api_role', $account->role);

        // Agar $request->user() bisa mengambil akun tersebut
        $request->setUserResolver(function () use ($account) {
            return $account;
        });

        return $next($request);
    }
}
