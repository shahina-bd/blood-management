<?php

namespace App\Repositories\BloodGroup;

use App\Models\BloodGroup;

interface BloodGroupRepositoryInterface
{
    public function all();
    public function findById(int $id): ?BloodGroup;
    public function store(array $data): BloodGroup;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
