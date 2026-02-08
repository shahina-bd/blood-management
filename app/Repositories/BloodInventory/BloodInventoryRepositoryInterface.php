<?php

namespace App\Repositories\BloodInventory;

use App\Models\BloodInventory;

interface BloodInventoryRepositoryInterface
{
    public function all();
    public function findById(int $id): ?BloodInventory;
    public function store(array $data): BloodInventory;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
