<?php

namespace App\Services;

use App\Exceptions\ErrorInvalidateTokenException;
use App\Exceptions\InvalidCredentialsException;
use App\Exceptions\UserAlreadyExistsException;
use App\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    protected $userRepository;
    protected $jwtService;
    public function __construct(UserRepositoryInterface $userRepository, JwtService $jwtService)

    {
        $this->userRepository = $userRepository;
        $this->jwtService = $jwtService;
    }

    public function register($data)
    {
        $checkUser = $this->userRepository->findByEmail($data['email']);
        if ($checkUser) {
            throw new UserAlreadyExistsException();
        }
        $data['password'] = Hash::make($data['password']);
        $user = $this->userRepository->create($data);
        $token = $this->jwtService->generateTokenFromUser($user);

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    public function login(array $credentials)
    {
        $user = $this->userRepository->findByEmail($credentials['email']);

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw new InvalidCredentialsException();
        }

        $token = $this->jwtService->generateTokenCredentials($credentials);

        return [
            'user' => $user,
            'token' => $token
        ];
    }


    public function logout()
    {
        $invalidate = $this->jwtService->invalidateToken();
        if (!$invalidate) {
            throw new ErrorInvalidateTokenException();
        }
        return $this->jwtService->invalidateToken();
    }
}
