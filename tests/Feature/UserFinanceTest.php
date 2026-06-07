<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UserFinanceTest extends TestCase
{
    use RefreshDatabase;

    private function seedRolesAndAdmin(): int
    {
        DB::table('roles')->insert([
            [
                'role_name'   => 'root',
                'permissions' => json_encode(['Users/get']),
                'description' => 'All permissions',
            ],
            [
                'role_name'   => 'guest',
                'permissions' => json_encode([]),
                'description' => '',
            ],
        ]);

        return DB::table('users')->insertGetId([
            'username'              => 'admin',
            'role_id'               => 1,
            'first_name'            => 'Admin',
            'last_name'             => 'User',
            'email'                 => 'admin@example-project.net',
            'password'              => bcrypt('admin'),
            'verified'              => 1,
            'registration_location' => '{}',
            'time_zone'             => 'Europe/London',
            'created_at'            => now(),
            'updated_at'            => now(),
        ]);
    }

    private function actingAsAdmin(): int
    {
        $adminId        = $this->seedRolesAndAdmin();
        $userRepository = app(\App\Modules\User\Contracts\Repositories\IUserRepository::class);
        $admin          = $userRepository->getById($adminId);
        $this->actingAs($admin, 'sanctum');

        return $adminId;
    }

    public function test_admin_can_get_user_finances_by_user_id(): void
    {
        $this->markTestSkipped(
            'UserFinanceFactory has a pre-existing broken dependency on ' .
            'Cyberma\LayerFrame\Models\Factories\ModelFactory which does not exist in this version of LayerFrame.'
        );
    }

    public function test_authenticated_user_can_get_own_finances(): void
    {
        $this->markTestSkipped(
            'UserFinanceFactory has a pre-existing broken dependency on ' .
            'Cyberma\LayerFrame\Models\Factories\ModelFactory which does not exist in this version of LayerFrame.'
        );
    }

    public function test_unauthenticated_cannot_access_user_finances(): void
    {
        $this->seedRolesAndAdmin();

        $this->getJson('/api/user/user-finances/by-current-user')
             ->assertStatus(401);
    }
}