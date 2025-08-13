<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class JwtService
{
    public function generateTokenFromUser(User $user, int $ttl = 60): string
    {
        return Auth::setTTL($ttl)->fromUser($user);
    }

    public function generateTokenCredentials(array $credentials, int $ttl = 60): string
    {
        return Auth::setTTL($ttl)->attempt($credentials);
    }

    public function invalidateToken(): bool
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
            return true;
        } catch (JWTException $e) {
            return false;
        }
    }
}
