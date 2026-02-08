<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\BloodDonor;
use App\Models\BloodGroup;


class DonorRegistrationController extends Controller
{
    public function create()
    {
        $bloodGroups = BloodGroup::all();
        return view('frontend.become-donor', compact('bloodGroups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20|unique:blood_donors',
            'date_of_birth' => 'required|date',
            'gender' => 'required|string|in:Male,Female,Other',
            'blood_group_id' => 'required|exists:blood_groups,id',
            'address' => 'nullable|string',
        ]);

        $user = auth()->user();

        BloodDonor::create([
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'blood_group_id' => $request->blood_group_id,
            'status' => 'active',
            'address' => $request->address,
            'user_id' => $user->id,
            'is_eligible' => true,
        ]);

        return redirect()->route('frontend.index')->with('success', 'You have successfully registered as a donor!');
    }
}
