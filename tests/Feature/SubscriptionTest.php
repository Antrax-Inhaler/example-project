<?php
// tests/Feature/SubscriptionTest.php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    private function seedRolesAndAdmin(): int
    {
        DB::table('roles')->insert([
            [
                'role_name'   => 'root',
                'permissions' => json_encode(['Subscriptions/get', 'Subscriptions/create', 'Subscriptions/update', 'Subscriptions/delete']),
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

    private function actingAsAdmin(): void
    {
        $adminId        = $this->seedRolesAndAdmin();
        $userRepository = app(\App\Modules\User\Contracts\Repositories\IUserRepository::class);
        $admin          = $userRepository->getById($adminId);
        $this->actingAs($admin, 'sanctum');
    }

    private function createSubscription(array $overrides = []): int
    {
        return DB::table('subscriptions')->insertGetId(array_merge([
            'name'       => 'Basic Plan',
            'price'      => 9.99,
            'currency'   => 'USD',
            'interval'   => 'monthly',
            'active'     => true,
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides));
    }

    public function test_admin_can_list_subscriptions(): void
    {
        $this->actingAsAdmin();
        $this->createSubscription();

        $response = $this->getJson('/api/admin/subscriptions');

        $response->assertOk()
                 ->assertJsonPath('error', false)
                 ->assertJsonStructure(['data']);
    }

    public function test_admin_can_show_a_subscription(): void
    {
        $this->actingAsAdmin();
        $id = $this->createSubscription(['name' => 'Pro Plan']);

        $response = $this->getJson("/api/admin/subscriptions/{$id}");

        $response->assertOk()
                 ->assertJsonPath('error', false)
                 ->assertJsonPath('data.id', $id);
    }

public function test_admin_can_create_a_subscription(): void
{
    $this->actingAsAdmin();

    $payload = [
        'header' => [],
        'body'   => [
            'name'     => 'Enterprise Plan',
            'price'    => 99.99,
            'currency' => 'USD',
            'interval' => 'monthly',
            'active'   => true,
        ],
    ];

    $response = $this->postJson('/api/admin/subscriptions', $payload);

    $response->assertStatus(201)  // controller returns 201 for creates
             ->assertJsonPath('error', false);

    $this->assertDatabaseHas('subscriptions', ['name' => 'Enterprise Plan']);
}
    public function test_admin_can_delete_a_subscription(): void
    {
        $this->actingAsAdmin();
        $id = $this->createSubscription();

        $response = $this->deleteJson("/api/admin/subscriptions/{$id}");

        $response->assertOk()
                 ->assertJsonPath('error', false);

        $this->assertDatabaseMissing('subscriptions', ['id' => $id]);
    }

    public function test_unauthenticated_cannot_list_subscriptions(): void
    {
        $this->seedRolesAndAdmin();

        $this->getJson('/api/admin/subscriptions')
             ->assertStatus(401);
    }
}