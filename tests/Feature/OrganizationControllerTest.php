<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class OrganizationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_organizations_index_renders_map_data_for_geolocated_organizations(): void
    {
        $role = Role::create(['name' => 'super_admin', 'label' => 'System administrator']);
        $user = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'password-password']);
        $user->roles()->attach($role);

        Organization::create([
            'name' => 'Mapped Partner',
            'type' => 'institution',
            'address' => 'Amman',
            'latitude' => 31.95,
            'longitude' => 35.91,
        ]);
        Organization::create([
            'name' => 'Partner Without Coordinates',
            'type' => 'association',
        ]);

        $response = $this->actingAs($user)->get(route('organizations.index'));

        $response->assertOk()
            ->assertViewHas('organizationsForMap', function (Collection $organizationsForMap): bool {
                return $organizationsForMap->all() === [[
                    'name' => 'Mapped Partner',
                    'address' => 'Amman',
                    'latitude' => 31.95,
                    'longitude' => 35.91,
                ]];
            });
    }
}
