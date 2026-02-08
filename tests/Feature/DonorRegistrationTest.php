<?php

namespace Tests\Feature;

use App\Models\BloodGroup;
use App\Models\User;
use App\Models\BloodDonor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonorRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_become_donor_form()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('donor.register.create'));

        $response->assertStatus(200);
        $response->assertViewIs('frontend.become-donor');
    }

    public function test_authenticated_user_can_register_as_donor()
    {
        $user = User::factory()->create();
        $bloodGroup = BloodGroup::factory()->create();

        $donorData = [
            'phone' => '1234567890',
            'date_of_birth' => '1990-01-01',
            'gender' => 'Male',
            'blood_group_id' => $bloodGroup->id,
            'address' => '123 Test St',
        ];

        $response = $this->actingAs($user)->post(route('donor.register.store'), $donorData);

        $response->assertRedirect(route('frontend.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('blood_donors', [
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '1234567890',
            'blood_group_id' => $bloodGroup->id,
        ]);
    }
}
