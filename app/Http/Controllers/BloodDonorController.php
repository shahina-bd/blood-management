<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\BloodDonor\BloodDonorRepositoryInterface;

class BloodDonorController extends Controller
{
    protected $donorRepo;

    public function __construct(BloodDonorRepositoryInterface $donorRepo)
    {
        $this->donorRepo = $donorRepo;
    }

    public function index()
    {
        $donors = $this->donorRepo->all();

        return view(
            view: 'blood_donors.index',
            data: compact(var_name: 'donors')
        );
    }

    public function create()
    {
        return view('blood_donors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:blood_donors',
            'phone' => 'required|unique:blood_donors',
            'date_of_birth' => 'required|date',
            'gender' => 'required',
            'blood_group_id' => 'required|exists:blood_groups,id',
            'status' => 'nullable',
            'address' => 'nullable',
            'is_eligible' => 'boolean',
            'notes' => 'nullable',
        ]);

        $this->donorRepo->store($data);

        return redirect()
            ->route('blood-donors.index')
            ->with('success', 'Blood donor created successfully');

    }

    public function show($id)
    {
        return response()->json(
            $this->donorRepo->findById($id)
        );
    }

    public function edit($id)
    {
        $donor = $this->donorRepo->findById($id);
        return view('blood_donors.edit', compact('donor'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:blood_donors,email,' . $id,
            'phone' => 'sometimes|unique:blood_donors,phone,' . $id,
            'date_of_birth' => 'sometimes|date',
            'gender' => 'sometimes',
            'blood_group_id' => 'sometimes|exists:blood_groups,id',
            'status' => 'nullable',
            'address' => 'nullable',
            'is_eligible' => 'boolean',
            'notes' => 'nullable',
        ]);

        $this->donorRepo->update($id, $data);

        return redirect()
            ->route('blood-donors.index')
            ->with('success', 'Blood donor updated successfully');
    }

    public function destroy($id)
    {
        $this->donorRepo->delete($id);

        return redirect()
            ->route('blood-donors.index')
            ->with('success', 'Blood donor deleted successfully');
    }
}
