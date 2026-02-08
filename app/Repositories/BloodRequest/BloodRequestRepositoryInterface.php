<?php

namespace App\Repositories\BloodRequest;

use App\Models\BloodRequest;

interface BloodRequestRepositoryInterface
{
    public function all();
    public function findById(int $id): ?BloodRequest;
    public function store(array $data): BloodRequest;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
