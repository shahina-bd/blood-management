<?php

namespace App\Repositories\BloodDonor;

use App\Models\BloodDonor;

class BloodDonorRepository implements BloodDonorRepositoryInterface
{
    public function all()
    {
        return BloodDonor::with('bloodGroup')->latest()->get();
    }

    public function findById(int $id): ?BloodDonor
    {
        return BloodDonor::find($id);
    }

    public function store(array $data): BloodDonor
    {
        return BloodDonor::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $donor = BloodDonor::findOrFail($id);
        return $donor->update($data);
    }

    public function delete(int $id): bool
    {
        return BloodDonor::destroy($id);
    }
}
