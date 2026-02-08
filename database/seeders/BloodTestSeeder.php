<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\BloodTest;
use App\Models\BloodDonor;
use App\Models\BloodGroup;
use App\Models\User;

class BloodTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some donors
        $donors = BloodDonor::all();

        if ($donors->isEmpty()) {
            return; // Cannot seed tests without donors
        }

        // Get admin user for tested_by/approved_by
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $userId = $admin ? $admin->id : null;

        foreach ($donors as $donor) {
            // Create a passed test
            BloodTest::create([
                'donor_id' => $donor->id,
                'blood_group_id' => $donor->blood_group_id,
                'hiv' => 'Negative',
                'hepatitis_b' => 'Negative',
                'hepatitis_c' => 'Negative',
                'malaria' => 'Negative',
                'dengue' => 'Negative',
                'chikungunya' => 'Negative',
                'other' => 'None',
                'result' => 'Fit to Donate',
                'status' => 'approved',
                'tested_by' => $userId,
                'approved_by' => $userId,
            ]);

            // Create a pending test (maybe for a recent donation attempt)
            BloodTest::create([
                'donor_id' => $donor->id,
                'blood_group_id' => $donor->blood_group_id,
                'status' => 'pending',
                'tested_by' => $userId,
            ]);
        }
    }
}
