<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\BloodRequest;
use App\Models\BloodGroup;
use App\Models\Hospital;
use App\Models\User;

class BloodRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // === Ensure we have a valid Hospital ===
        $hospital = Hospital::first();
        if (!$hospital) {
            $hospital = Hospital::create([
                'hospital_name' => 'General Hospital Default',
                'email' => 'contact@generalhospital.com',
                'contact_person' => 'Dr. Smith',
                'phone' => '1234567890',
                'address' => '123 Main St, Cityville',
            ]);
        }

        // === Ensure we have a valid Blood Group ===
        $bloodGroup = BloodGroup::first();
        if (!$bloodGroup) {
            $bloodGroup = BloodGroup::create([
                'name' => 'A+',
                'status' => 'active',
            ]);
        }

        // === Try to find an admin or user for 'accepted_by' ===
        $admin = User::where('role', 'admin')->first();
        $user = $admin ?: User::first();
        $userId = $user ? $user->id : null;


        // === Create Seed Data ===

        // 1. Pending Request
        BloodRequest::create([
            'hospital_id' => $hospital->id,
            'blood_group_id' => $bloodGroup->id,
            'quantity' => 5,
            'request_date' => now(),
            'status' => 'pending',
            'accepted_by' => null,
        ]);

        // 2. Approved Request
        $request2 = BloodRequest::create([
            'hospital_id' => $hospital->id,
            'blood_group_id' => $bloodGroup->id,
            'quantity' => 2,
            'request_date' => now()->subDays(1),
            'status' => 'approved',
            'accepted_by' => $userId,
        ]);

        // 3. Fulfilled Request
        $request3 = BloodRequest::create([
            'hospital_id' => $hospital->id,
            'blood_group_id' => $bloodGroup->id,
            'quantity' => 3,
            'request_date' => now()->subDays(2),
            'status' => 'fulfilled',
            'accepted_by' => $userId,
        ]);
    }
}
