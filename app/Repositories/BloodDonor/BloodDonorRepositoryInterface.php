<?php

namespace App\Repositories\BloodDonor;

use App\Models\BloodDonor;

interface BloodDonorRepositoryInterface
{
    public function all();
    public function findById(int $id): ?BloodDonor;
    public function store(array $data): BloodDonor;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
