<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Kamar;
use Illuminate\Database\Eloquent\Collection;

interface KamarRepositoryInterface extends BaseRepositoryInterface
{
    public function getAllWithPenghuni():Collection;

    public function getFindPenghuni(int $id):Kamar;

    public function updateStatus(int $id, string $status):Kamar;

    public function getAvailable():Collection;
}
