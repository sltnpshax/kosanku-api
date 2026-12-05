<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly AuthService $authService
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->authService->register($request->validated());

        return $this->successResponse($user, 'Registrasi admin berhasil', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $tokenPayload = $this->authService->login($request->validated());

        return $this->successResponse($tokenPayload, 'Login berhasil');
    }

    public function me(): JsonResponse
    {
        $user = $this->authService->getAuthenticatedUser();

        return $this->successResponse($user, 'Profil admin berhasil diambil');
    }

    public function refresh(): JsonResponse
    {
        $tokenPayload = $this->authService->refreshToken();

        return $this->successResponse($tokenPayload, 'Token berhasil diperbarui');
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return $this->successResponse(null, 'Logout berhasil, token udah dinonaktifkan');
    }
}
