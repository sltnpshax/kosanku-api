<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Penghuni;
use App\Repositories\Contracts\PenghuniRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class PenghuniRepository extends BaseRepository implements PenghuniRepositoryInterface
{
    public function __construct(Penghuni $model)
    {
        parent::__construct($model);
    }

    public function getAllWithKamar(): Collection
    {
        return $this->model->newQuery()
        ->with('kamar')
        ->latest()
        ->get();
    }

    public function getFindKamar(int $id): Penghuni
    {
        /** $@var Penghuni $penghuni */

        $penghuni = $this->model->newQuery()
        ->with('Kamar')
        ->findOrFail($id);

        return $penghuni;
    }
}
