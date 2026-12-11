<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePenghuniRequest;
use App\Http\Requests\UpdatePenghuniRequest;
use App\Services\PenghuniService;
use App\Traits\apiResponse;
use Illuminate\Http\JsonResponse;

class PenghuniController extends Controller
{
    use apiResponse;

        public function __construct(
            private readonly PenghuniService $penghuniService
        )
        {}

    public function index(): JsonResponse
    {
       $penghunis = $this->penghuniService->getAllWithPenghuni();

       return $this->successResponse($penghunis,'Data Penghuni Berhasil diambil');
    }

    public function store(StorePenghuniRequest $request): JsonResponse
{
    $penghuni = $this->penghuniService->createPenghuni($request->validated());

    return $this->createdResponse($penghuni,'Data penghuni berhasil ditambahkan');
}

    public function show(int $penghuni): JsonResponse
    {
        $detailPenghuni = $this->penghuniService->getPenghuniById($penghuni);

        return $this->successResponse($detailPenghuni,'Detail penghuni berhasil diambil');
    }

    public function update(UpdatePenghuniRequest $request, int $penghuni): JsonResponse
    {

        $updatePenghuni = $this->penghuniService->UpdatePenghuni($penghuni, $request->validated());

        return $this->successResponse($updatePenghuni,'Data penghuni berhasil diperbarui');
    }

    public function destroy(int $penghuni): JsonResponse
    {
        $this->penghuniService->deletePenghuni($penghuni);

        return $this->successResponse(null,'Data penghuni berhasil dihapus');
    }
}

