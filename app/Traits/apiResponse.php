<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait apiResponse
{
    protected function successResponse(
        mixed $data = null,
        string $message = 'Permintaan berhasil diproses',
        int $statusCode = 200
    ): JsonResponse {
        $payload = [
            'status' => 'success',
            'message' => $message,
        ];

        if ($data !== null) {
            $payload['data'] = $data;
        }

        return response()->json($payload, $statusCode);
    }

    protected function createdResponse(
        mixed $data = null,
        string $message = 'Data berhasil ditambahkan'
    ): JsonResponse {
        return $this->successResponse($data, $message, JsonResponse::HTTP_CREATED);
    }

    protected function errorResponse(
        string $message = 'Terjadi kesalahan pada permintaan',
        int $statusCode = 400,
        mixed $errors = null
    ): JsonResponse {
        $payload = [
            'status' => 'error',
            'message' => $message,
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $statusCode);
    }
}
