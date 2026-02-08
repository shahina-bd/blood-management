<?php

namespace App\Http\Controllers;

use App\Repositories\BloodInventory\BloodInventoryRepositoryInterface;
use App\Models\BloodDonor;
use App\Models\BloodRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BloodInventoryController extends Controller
{
    private $bloodInventoryRepository;

    public function __construct(BloodInventoryRepositoryInterface $bloodInventoryRepository)
    {
        $this->bloodInventoryRepository = $bloodInventoryRepository;
    }

    public function index()
    {
        $bloodInventories = $this->bloodInventoryRepository->all();
        return view('blood_inventories.index', compact('bloodInventories'));
    }

    public function create()
    {
        $donors = BloodDonor::all();
        // Maybe filter requests that are approved but not fulfilled?
        $requests = BloodRequest::where('status', 'approved')->orWhere('status', 'pending')->get();
        return view('blood_inventories.create', compact('donors', 'requests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'donor_id' => 'required|exists:blood_donors,id',
            'request_id' => 'required|exists:blood_requests,id',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:available,issued,discarded',
        ]);

        $data = $request->all();
        if ($data['status'] === 'issued') {
            $data['issue_id'] = Auth::id();
        }

        $this->bloodInventoryRepository->store($data);

        return redirect()->route('blood-inventories.index')
            ->with('success', 'Blood inventory created successfully.');
    }

    public function edit($id)
    {
        $bloodInventory = $this->bloodInventoryRepository->findById($id);
        $donors = BloodDonor::all();
        $requests = BloodRequest::all();
        return view('blood_inventories.edit', compact('bloodInventory', 'donors', 'requests'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'donor_id' => 'required|exists:blood_donors,id',
            'request_id' => 'required|exists:blood_requests,id',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:available,issued,discarded',
        ]);

        $data = $request->all();

        if ($data['status'] === 'issued') {
            $data['issue_id'] = Auth::id(); // Assign issuer if setting to issued
        }
        // What if un-issuing? nullable logic might need care, but for now this is fine.

        $this->bloodInventoryRepository->update($id, $data);

        return redirect()->route('blood-inventories.index')
            ->with('success', 'Blood inventory updated successfully.');
    }

    public function destroy($id)
    {
        $this->bloodInventoryRepository->delete($id);

        return redirect()->route('blood-inventories.index')
            ->with('success', 'Blood inventory deleted successfully.');
    }
}
