<?php

namespace App\Http\Controllers;

use App\Repositories\BloodTest\BloodTestRepositoryInterface;
use App\Models\BloodGroup;
use App\Models\BloodDonor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BloodTestController extends Controller
{
    private $bloodTestRepository;

    public function __construct(BloodTestRepositoryInterface $bloodTestRepository)
    {
        $this->bloodTestRepository = $bloodTestRepository;
    }

    public function index()
    {
        $bloodTests = $this->bloodTestRepository->all();
        return view('blood_tests.index', compact('bloodTests'));
    }

    public function create()
    {
        $donors = BloodDonor::all();
        $bloodGroups = BloodGroup::where('status', 'active')->get();
        return view('blood_tests.create', compact('donors', 'bloodGroups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'donor_id' => 'required|exists:blood_donors,id',
            'blood_group_id' => 'required|exists:blood_groups,id',
            'hiv' => 'nullable|string',
            'hepatitis_b' => 'nullable|string',
            'hepatitis_c' => 'nullable|string',
            'malaria' => 'nullable|string',
            'dengue' => 'nullable|string',
            'chikungunya' => 'nullable|string',
            'other' => 'nullable|string',
            'result' => 'nullable|string',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $data = $request->all();
        $data['tested_by'] = Auth::id(); // Assign current user as tester? Or leave null and update later?
        // Assuming creation implies testing started or done.

        $this->bloodTestRepository->store($data);

        return redirect()->route('blood-tests.index')
            ->with('success', 'Blood test created successfully.');
    }

    public function edit($id)
    {
        $bloodTest = $this->bloodTestRepository->findById($id);
        $donors = BloodDonor::all();
        $bloodGroups = BloodGroup::where('status', 'active')->get();
        return view('blood_tests.edit', compact('bloodTest', 'donors', 'bloodGroups'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'donor_id' => 'required|exists:blood_donors,id',
            'blood_group_id' => 'required|exists:blood_groups,id',
            'hiv' => 'nullable|string',
            'hepatitis_b' => 'nullable|string',
            'hepatitis_c' => 'nullable|string',
            'malaria' => 'nullable|string',
            'dengue' => 'nullable|string',
            'chikungunya' => 'nullable|string',
            'other' => 'nullable|string',
            'result' => 'nullable|string',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $data = $request->all();

        if ($request->status === 'approved' || $request->status === 'rejected') {
            $data['approved_by'] = Auth::id();
        }

        $this->bloodTestRepository->update($id, $data);

        return redirect()->route('blood-tests.index')
            ->with('success', 'Blood test updated successfully.');
    }

    public function destroy($id)
    {
        $this->bloodTestRepository->delete($id);

        return redirect()->route('blood-tests.index')
            ->with('success', 'Blood test deleted successfully.');
    }
}
