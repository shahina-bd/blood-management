<?php

namespace Database\Factories;

use App\Models\BloodDonor;
use App\Models\BloodGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

class BloodDonorFactory extends Factory
{
    protected $model = BloodDonor::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->unique()->numerify('01#########'),
            'date_of_birth' => $this->faker->date('Y-m-d', '-18 years'),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'blood_group_id' => BloodGroup::inRandomOrder()->first()->id,
            'status' => $this->faker->randomElement(['active', 'inactive']),
            'address' => $this->faker->address,
            'is_eligible' => $this->faker->boolean(80),
            'notes' => $this->faker->sentence,
        ];
    }
}
