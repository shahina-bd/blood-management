<?php

namespace App\Repositories\BloodInventory;

use App\Models\BloodInventory;

class BloodInventoryRepository implements BloodInventoryRepositoryInterface
{
    public function all()
    {
        return BloodInventory::with(['donor', 'bloodRequest', 'issuedBy'])->get();
    }

    public function findById(int $id): ?BloodInventory
    {
        return BloodInventory::with(['donor', 'bloodRequest', 'issuedBy'])->find($id);
    }

    public function store(array $data): BloodInventory
    {
        return BloodInventory::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $bloodInventory = BloodInventory::find($id);
        if ($bloodInventory) {
            return $bloodInventory->update($data);
        }
        return false;
    }

    public function delete(int $id): bool
    {
        $bloodInventory = BloodInventory::find($id);
        if ($bloodInventory) {
            return $bloodInventory->delete();
        }
        return false;
    }
}
