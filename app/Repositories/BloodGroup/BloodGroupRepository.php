<?php

namespace App\Repositories\BloodGroup;

use App\Models\BloodGroup;

class BloodGroupRepository implements BloodGroupRepositoryInterface
{
    public function all()
    {
        return BloodGroup::latest()->get();
    }

    public function findById(int $id): ?BloodGroup
    {
        return BloodGroup::find($id);
    }

    public function store(array $data): BloodGroup
    {
        return BloodGroup::create($data);
    }

    public function update(int $id, array $data): bool
    {
        return BloodGroup::where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        return BloodGroup::destroy($id);
    }
}
