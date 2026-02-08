<?php

namespace App\Http\Controllers;

use App\Repositories\BloodGroup\BloodGroupRepositoryInterface;
use Illuminate\Http\Request;

class BloodGroupController extends Controller
{
    private $bloodGroupRepository;

    public function __construct(BloodGroupRepositoryInterface $bloodGroupRepository)
    {
        $this->bloodGroupRepository = $bloodGroupRepository;
    }

    public function index()
    {
        $bloodGroups = $this->bloodGroupRepository->all();
        return view('blood_groups.index', compact('bloodGroups'));
    }

    public function create()
    {
        return view('blood_groups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:blood_groups',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $this->bloodGroupRepository->store($request->all());

        return redirect()->route('blood-groups.index')
            ->with('success', 'Blood group created successfully.');
    }

    public function edit($id)
    {
        $bloodGroup = $this->bloodGroupRepository->findById($id);
        return view('blood_groups.edit', compact('bloodGroup'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:blood_groups,name,' . $id,
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $this->bloodGroupRepository->update($id, $request->all());

        return redirect()->route('blood-groups.index')
            ->with('success', 'Blood group updated successfully.');
    }

    public function destroy($id)
    {
        $this->bloodGroupRepository->delete($id);

        return redirect()->route('blood-groups.index')
            ->with('success', 'Blood group deleted successfully.');
    }
}
