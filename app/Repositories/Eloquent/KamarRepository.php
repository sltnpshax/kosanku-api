<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Kamar;
use App\Repositories\Contracts\KamarRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class KamarRepository extends BaseRepository implements KamarRepositoryInterface
{
    public function __construct(Kamar $model)
    {
        parent::__construct($model);
    }

    public function getAllWithPenghuni(): Collection
    {
        return $this->model->newQuery()
        ->with('penghuni')
        ->latest()
        ->get();
    }

    public function getFindPenghuni(int $id): Kamar
    {
        /** @var Kamar $kamar */
        $kamar = $this->model->newQuery()
        ->with('penghuni')
        ->findOrFail($id);

        return $kamar;
    }

    public function updateStatus(int $id, string $status): Kamar
    {
        /** @var Kamar $kamar */
        $kamar = $this->findOrFail($id);
        $kamar->update(['status' => $status]);

        /** @var Kamar $freshkamar */
        $freshkamar = $kamar->fresh();

        return $freshkamar;
    }

     public function getAvailable(): Collection
    {
        return $this->model->newQuery()
        ->where('status', 'tersedia')
        ->latest()
        ->get();
    }
}
