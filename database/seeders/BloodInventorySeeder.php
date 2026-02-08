<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BloodInventory;
use App\Models\BloodDonor;
use App\Models\BloodRequest;
use App\Models\User;

class BloodInventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some donors
        $donors = BloodDonor::all();

        if ($donors->isEmpty()) {
            return; // Cannot seed inventory without donors
        }

        // Get some requests
        $requests = BloodRequest::all();
        if ($requests->isEmpty()) {
            return; // Cannot seed inventory without requests (based on current implementation)
        }

        // Get admin user for issue_id
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $userId = $admin ? $admin->id : null;

        foreach ($requests as $request) {
            // For each request, fulfill it with some inventory from a donor
            // We'll pick a random donor for now, ideally one with matching blood group
            $matchingDonor = BloodDonor::where('blood_group_id', $request->blood_group_id)->first();

            if ($matchingDonor) {
                // Determine status based on request status
                if ($request->status === 'fulfilled' || $request->status === 'approved') {
                    BloodInventory::create([
                        'donor_id' => $matchingDonor->id,
                        'request_id' => $request->id,
                        'quantity' => $request->quantity,
                        'status' => 'issued',
                        'issue_id' => $userId,
                    ]);
                } else {
                    // For pending requests, we might have inventory available but not issued
                    BloodInventory::create([
                        'donor_id' => $matchingDonor->id,
                        'request_id' => $request->id,
                        'quantity' => $request->quantity,
                        'status' => 'available',
                        'issue_id' => null,
                    ]);
                }
            }
        }
    }
}
