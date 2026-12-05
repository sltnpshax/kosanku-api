<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Penghuni;
use Illuminate\Database\Eloquent\Collection;

interface PenghuniRepositoryInterface extends BaseRepositoryInterface
{
    public function getAllWithKamar(): Collection;

    public function getFindKamar(int $id): Penghuni;
}
