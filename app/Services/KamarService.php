<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Kamar;
use App\Repositories\Contracts\KamarRepositoryInterface;
use DomainException;
use Illuminate\Database\Eloquent\Collection;

class KamarService
{
    public function __construct(
    private readonly KamarRepositoryInterface $kamarRepository
    ){}

    public function getAllWithKamar():Collection
    {
        return $this->kamarRepository->getAllWithPenghuni();
    }

    public function getKamarWithId(int $id):Kamar
    {
        return $this->kamarRepository->getFindPenghuni($id);
    }

    public function createKamar(array $data):Kamar
    {
        /** @var Kamar $kamar */
        $kamar = $this->kamarRepository->create($data);

        return $kamar;
    }

    public function UpdateKamar(int $id, array $data):Kamar
    {
        /** @var Kamar $kamar */
        $kamar = $this->kamarRepository->update($id,$data);

        return $kamar;
    }

    public function UpdateStatusKamar(int $id, string $status):Kamar
    {
        return $this->kamarRepository->updateStatus($id,$status);
    }

    public function deleteKamar(int $id):void
    {
        $kamar = $this->kamarRepository->findOrFail($id);

        if($kamar->status === 'terisi') {
            throw new DomainException('Kamar yang masih terisi tidak dapat dihapus.');
        }

        $this->kamarRepository->delete($id);
    }

    public function getAvailable():Collection
    {
        return $this->kamarRepository->getAvailable();
    }
}
