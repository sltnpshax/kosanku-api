<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Penghuni;
use App\Repositories\Contracts\KamarRepositoryInterface;
use App\Repositories\Contracts\PenghuniRepositoryInterface;
use DomainException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PenghuniService
{
    public function __construct(
    private readonly PenghuniRepositoryInterface $penghuniRepository,
    private readonly KamarRepositoryInterface $kamarRepository
    ){}

    public function getAllWithPenghuni(): Collection
    {
        return $this->penghuniRepository->getAllWithKamar();
    }

    public function getPenghuniById(int $id): Penghuni
    {
        return $this->penghuniRepository->getFindKamar($id);
    }

    public function createPenghuni(array $data): Penghuni
    {
        return DB::transaction(function () use ($data): Penghuni {
            $kamar = $this->kamarRepository->findOrFail((int) $data['kamar_id']);

            if ($kamar->status === 'terisi') {
                throw new DomainException('Kamar ini sudah diisi oleh penghuni lain.');
            }

            /** @var Penghuni $penghuni */
            $penghuni = $this->penghuniRepository->create($data);
            $this->kamarRepository->updateStatus($kamar->id, 'terisi');

            return $penghuni->load('kamar');
        });
    }

    public function UpdatePenghuni(int $id , array $data):Penghuni
    {
        /** @var Penghuni $penghuni */
        $penghuni = $this->penghuniRepository->update($id,$data);

        return $penghuni;
    }

    public function deletePenghuni(int $id): void
    {
        DB::transaction(function() use ($id):void{
            /** @var Penghuni $penghuni */
            $penghuni = $this->penghuniRepository->findOrFail($id);
            $kamarId = (int) $penghuni->kamar_id;

            $this->penghuniRepository->delete($id);
            $this->kamarRepository->updateStatus($kamarId,'tersedia');
        });
    }
}
