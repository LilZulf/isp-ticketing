<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    // public function register(Request $request)
    // {
    //     return $this->authService->register($request->all());
    // }

    public function login(Request $request)
    {
        return $this->authService->login($request->all());
    }

    public function logout()
    {
        return $this->authService->logout();
    }

    public function me(Request $request)
    {
        return $this->authService->me();
    }

    public function refresh()
    {
        return $this->authService->refresh();
    }
}
