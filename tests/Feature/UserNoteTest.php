<?php
// tests/Feature/UserNoteTest.php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UserNoteTest extends TestCase
{
    use RefreshDatabase;

    private function seedRolesAndAdmin(): object
    {
        DB::table('roles')->insert([
            [
                'role_name'   => 'root',
                'permissions' => json_encode(['Users/get', 'Users/update']),
                'description' => 'All permissions',
            ],
            [
                'role_name'   => 'guest',
                'permissions' => json_encode([]),
                'description' => '',
            ],
        ]);

        $adminId = DB::table('users')->insertGetId([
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

        return (object) ['adminId' => $adminId];
    }

    private function createTargetUser(): int
    {
        return DB::table('users')->insertGetId([
            'username'              => 'targetuser',
            'role_id'               => 2,
            'first_name'            => 'Target',
            'last_name'             => 'User',
            'email'                 => 'target@example-project.net',
            'password'              => bcrypt('password'),
            'verified'              => 1,
            'registration_location' => '{}',
            'time_zone'             => 'Europe/London',
            'created_at'            => now(),
            'updated_at'            => now(),
        ]);
    }

    private function actingAsAdmin(): int
    {
        $seeded  = $this->seedRolesAndAdmin();
        $adminId = $seeded->adminId;

        $userRepository = app(\App\Modules\User\Contracts\Repositories\IUserRepository::class);
        $admin          = $userRepository->getById($adminId);

        $this->actingAs($admin, 'sanctum');

        return $adminId;
    }

    public function test_admin_can_list_notes_for_a_user(): void
    {
        $adminId    = $this->actingAsAdmin();
        $targetId   = $this->createTargetUser();

        DB::table('user_notes')->insert([
            'user_id'    => $targetId,
            'author_id'  => $adminId,
            'body'       => 'This user needs attention.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->getJson("/api/admin/users/{$targetId}/notes");

        $response->assertOk()
                 ->assertJsonPath('error', false)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonPath('data.0.body', 'This user needs attention.');
    }

    public function test_admin_can_create_a_note_for_a_user(): void
    {
        $adminId  = $this->actingAsAdmin();
        $targetId = $this->createTargetUser();

        $payload = [
            'header' => [],
            'body'   => ['body' => 'Flagged for review.'],
        ];

        $response = $this->postJson("/api/admin/users/{$targetId}/notes", $payload);

        $response->assertOk()
                 ->assertJsonPath('error', false)
                 ->assertJsonPath('data.body', 'Flagged for review.')
                 ->assertJsonPath('data.userId', $targetId);

        $this->assertDatabaseHas('user_notes', [
            'user_id'   => $targetId,
            'author_id' => $adminId,
            'body'      => 'Flagged for review.',
        ]);
    }

    public function test_creating_a_note_with_empty_body_returns_422(): void
    {
        $this->actingAsAdmin();
        $targetId = $this->createTargetUser();

        $payload = [
            'header' => [],
            'body'   => ['body' => ''],
        ];

        $response = $this->postJson("/api/admin/users/{$targetId}/notes", $payload);

        $response->assertStatus(422)
                 ->assertJsonPath('error', true);
    }

    public function test_unauthenticated_request_is_rejected(): void
    {
        $this->seedRolesAndAdmin();
        $targetId = $this->createTargetUser();

        $this->getJson("/api/admin/users/{$targetId}/notes")
             ->assertStatus(401);
    }
}