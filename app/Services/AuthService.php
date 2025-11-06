<?php

namespace App\Services;

use App\Interfaces\AuthRepositoryInterface;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    protected $authRepository;

    public function __construct(AuthRepositoryInterface $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    // public function register(array $data)
    // {
    //     $validator = Validator::make($data, [
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|unique:users',
    //         'password' => 'required|string|min:6|confirmed',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['success' => false, 'message' => $validator->errors()], 422);
    //     }

    //     $user = $this->authRepository->register($data);
    //     return response()->json(['success' => true, 'message' => 'User registered successfully', 'user' => $user], 201);
    // }

    public function login(array $data)
    {
        $validator = Validator::make($data, [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        $token = $this->authRepository->login($data);
        if (!$token) {
            return response()->json(['success' => false, 'message' => 'Invalid email or password'], 401);
        }

        return $this->respondWithToken($token);
    }

    public function logout()
    {
        $this->authRepository->logout();
        return response()->json(['success' => true, 'message' => 'Successfully logged out']);
    }

    public function me()
    {
        
        $user = $this->authRepository->me();
        return response()->json(['success' => true, 'user' => $user]);
    }

    public function refresh()
    {
        $token = $this->authRepository->refresh();
        return $this->respondWithToken($token);
    }

    private function respondWithToken($token)
    {
        $guard = Auth::guard('api');

        return response()->json([
            'success' => true,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $guard->factory()->getTTL() * 60,
            'user' => $guard->user()
        ]);
    }
}
