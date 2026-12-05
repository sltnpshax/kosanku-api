<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
    public function all():Collection;

    public function findOrFail(int $id):Model;

    public function create(array $data): Model;

    public function update(int $id, array $data): Model;

    public function delete (int $id): bool;
}
