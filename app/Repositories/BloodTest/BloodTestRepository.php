<?php

namespace App\Repositories\BloodTest;

use App\Models\BloodTest;

class BloodTestRepository implements BloodTestRepositoryInterface
{
    public function all()
    {
        return BloodTest::with(['donor', 'bloodGroup', 'testedBy', 'approvedBy'])->get();
    }

    public function findById(int $id): ?BloodTest
    {
        return BloodTest::with(['donor', 'bloodGroup', 'testedBy', 'approvedBy'])->find($id);
    }

    public function store(array $data): BloodTest
    {
        return BloodTest::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $bloodTest = BloodTest::find($id);
        if ($bloodTest) {
            return $bloodTest->update($data);
        }
        return false;
    }

    public function delete(int $id): bool
    {
        $bloodTest = BloodTest::find($id);
        if ($bloodTest) {
            return $bloodTest->delete();
        }
        return false;
    }
}
