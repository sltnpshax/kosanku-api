<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKamarRequest;
use App\Http\Requests\UpdateKamarRequest;
use App\Http\Requests\UpdateStatusKamarRequest;
use App\Services\KamarService;
use App\Traits\apiResponse;
use Illuminate\Http\JsonResponse;

class KamarController extends Controller
{
    use apiResponse;

        public function __construct(
            private readonly KamarService $kamarService
        ){}

        public function index():JsonResponse
        {
            $kamar = $this->kamarService->getAllWithKamar();

            return $this->successResponse($kamar, 'Data kamar berhasil diambil');
        }

        public function store(StoreKamarRequest $request): JsonResponse
        {
            $kamar = $this->kamarService->createKamar($request->validated());

            return $this->successResponse($kamar, 'Kamar baru berhasil Ditamabahkan',201);
        }

    public function show(int $kamar): JsonResponse
    {
        $detailKamar = $this->kamarService->getKamarWithId($kamar);

        return $this->successResponse($detailKamar, 'Detail kamar berhasil diambil');
    }

    public function update(UpdateKamarRequest $request, int $kamar): JsonResponse
    {
        $updatedKamar = $this->kamarService->UpdateKamar($kamar,$request->validated());

        return $this->successResponse($updatedKamar, 'Data kamar berhasil diperbarui');
    }

    public function updateStatus(UpdateStatusKamarRequest $request, int $kamar): JsonResponse
    {
        $updatedKamar = $this->kamarService->UpdateStatusKamar($kamar,$request->validated('status'));

        return $this->successResponse($updatedKamar,'Status kamar berhasil diperbarui');
    }

    public function destroy(int $kamar): JsonResponse
    {
        $this->kamarService->deleteKamar($kamar);

        return $this->successResponse(null,'Kamar berhasil dihapus');
    }

    public function getAvailable():JsonResponse
    {
        $kamars = $this->kamarService->getAvailable();

        return $this->successResponse($kamars, 'Daftar kamar tersedia berhasil diambil');
    }
}
