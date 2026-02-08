<?php

namespace App\Repositories\BloodTest;

use App\Models\BloodTest;

interface BloodTestRepositoryInterface
{
    public function all();
    public function findById(int $id): ?BloodTest;
    public function store(array $data): BloodTest;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
