<?php

namespace App\Http\Controllers;

use App\Repositories\BloodRequest\BloodRequestRepositoryInterface;
use App\Models\Hospital;
use App\Models\BloodGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BloodRequestController extends Controller
{
    private $bloodRequestRepository;

    public function __construct(BloodRequestRepositoryInterface $bloodRequestRepository)
    {
        $this->bloodRequestRepository = $bloodRequestRepository;
    }

    public function index()
    {
        $bloodRequests = $this->bloodRequestRepository->all();
        return view('blood_requests.index', compact('bloodRequests'));
    }

    public function create()
    {
        $hospitals = Hospital::all();
        $bloodGroups = BloodGroup::where('status', 'active')->get();
        return view('blood_requests.create', compact('hospitals', 'bloodGroups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hospital_id' => 'required|exists:hospitals,id',
            'blood_group_id' => 'required|exists:blood_groups,id',
            'quantity' => 'required|integer|min:1',
            'request_date' => 'required|date',
            'status' => 'required|in:pending,approved,rejected,fulfilled',
        ]);

        $this->bloodRequestRepository->store($request->all());

        return redirect()->route('blood-requests.index')
            ->with('success', 'Blood request created successfully.');
    }

    public function edit($id)
    {
        $bloodRequest = $this->bloodRequestRepository->findById($id);
        $hospitals = Hospital::all();
        $bloodGroups = BloodGroup::where('status', 'active')->get();
        return view('blood_requests.edit', compact('bloodRequest', 'hospitals', 'bloodGroups'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'hospital_id' => 'required|exists:hospitals,id',
            'blood_group_id' => 'required|exists:blood_groups,id',
            'quantity' => 'required|integer|min:1',
            'request_date' => 'required|date',
            'status' => 'required|in:pending,approved,rejected,fulfilled',
        ]);

        $data = $request->all();

        // If status is changed to approved/fulfilled, we might want to track who accepted it
        // For now, let's just allow updating 'accepted_by' if passed, or we could automate it.
        // Assuming simplistic update for now.

        $this->bloodRequestRepository->update($id, $data);

        return redirect()->route('blood-requests.index')
            ->with('success', 'Blood request updated successfully.');
    }

    public function destroy($id)
    {
        $this->bloodRequestRepository->delete($id);

        return redirect()->route('blood-requests.index')
            ->with('success', 'Blood request deleted successfully.');
    }
}
