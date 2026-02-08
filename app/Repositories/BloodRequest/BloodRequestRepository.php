<?php

namespace App\Repositories\BloodRequest;

use App\Models\BloodRequest;

class BloodRequestRepository implements BloodRequestRepositoryInterface
{
    public function all()
    {
        return BloodRequest::with(['hospital', 'bloodGroup', 'acceptedBy'])->get();
    }

    public function findById(int $id): ?BloodRequest
    {
        return BloodRequest::with(['hospital', 'bloodGroup', 'acceptedBy'])->find($id);
    }

    public function store(array $data): BloodRequest
    {
        return BloodRequest::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $bloodRequest = BloodRequest::find($id);
        if ($bloodRequest) {
            return $bloodRequest->update($data);
        }
        return false;
    }

    public function delete(int $id): bool
    {
        $bloodRequest = BloodRequest::find($id);
        if ($bloodRequest) {
            return $bloodRequest->delete();
        }
        return false;
    }
}
