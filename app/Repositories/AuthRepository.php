<?php

namespace App\Repositories;

use App\Interfaces\AuthRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class AuthRepository implements AuthRepositoryInterface
{
    public function login(array $credentials)
    {
        // Pakai guard 'api' agar pakai JWTGuard
        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return null;
        }

        return $token;
    }

    public function logout()
    {
        Auth::guard('api')->logout();
    }

    public function refresh()
    {
        return Auth::guard('api')->refresh();
    }

    public function me()
    {
        return Auth::guard('api')->user();
    }
}
