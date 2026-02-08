<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\BloodDonor;

class BloodDonorSeeder extends Seeder
{
    public function run(): void
    {
        BloodDonor::factory()->count(50)->create();
    }
}
