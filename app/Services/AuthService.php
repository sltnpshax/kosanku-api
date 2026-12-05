<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;

class AuthService
{
    private function guard(): JWTGuard
    {
        /** @var JWTGuard $guard */
        $guard = auth('api');

        return $guard;
    }

    public function register(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    public function login(array $credentials): array
    {
        $token = $this->guard()->attempt($credentials);

        if (! $token) {
            throw new AuthenticationException('Email atau password salah');
        }

        return $this->formatTokenPayload((string) $token);
    }

    public function getAuthenticatedUser(): ?Authenticatable
    {
        return $this->guard()->user();
    }

    public function refreshToken(): array
    {
        return $this->formatTokenPayload($this->guard()->refresh());
    }

    public function logout(): void
    {
        $this->guard()->logout();
    }

    private function formatTokenPayload(string $token): array
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $this->guard()->factory()->getTTL() * 60,
        ];
    }
}
