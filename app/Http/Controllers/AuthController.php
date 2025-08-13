<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use App\Services\JwtService;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    protected $authService;
    protected $jwtService;
    public function __construct(AuthService $authService, JwtService $jwtService)
    {
        $this->authService = $authService;
        $this->jwtService = $jwtService;
    }
    public function register(RegisterRequest $registerRequest)
    {
        // make validation with RegisterRequest
        $validatedData = $registerRequest->validated();

        $response = $this->authService->register($validatedData);


        // Buat response dengan cookie
        $response = response()->json([
            "data" => [
                'message' => 'Registration successful',
                'user' => $response['user'],
                "token" => $response['token']
            ]
        ], 201);

        return $response;
    }

    public function login(LoginRequest $loginRequest)
    {
        $credentials = $loginRequest->validated();

        $response = $this->authService->login($credentials);

        return response()->json([
            "data" => [
                'message' => 'login successful',
                'user' => $response['user'],
                "token" => $response['token']
            ]
        ]);
    }

    public function me()
    {
        $user = Auth::user();
        return response()->json([
            "data" => [
                'message' => 'get user successfully',
                'user' => $user,
            ]
        ]);
    }

    public function logout()
    {
        $this->authService->logout();
        return response()->json(['message' => 'Successfully logged out']);
    }
}
