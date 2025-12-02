<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_users()
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        User::factory()->count(3)->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/users');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'email', 'role'],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_member_cannot_list_users()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);

        $response = $this->actingAs($member, 'sanctum')
            ->getJson('/api/v1/users');

        $response->assertStatus(403)
            ->assertJson([
                'error' => 'FORBIDDEN',
            ]);
    }

    public function test_admin_can_view_single_user()
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $user = User::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson("/api/v1/users/{$user->id}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $user->id,
                    'email' => $user->email,
                ],
            ]);
    }

    public function test_admin_can_create_user()
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/users', [
                'name' => 'New User',
                'email' => 'newuser@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'member',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => ['id', 'name', 'email', 'role'],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'newuser@example.com',
        ]);
    }

    public function test_member_cannot_create_user()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);

        $response = $this->actingAs($member, 'sanctum')
            ->postJson('/api/v1/users', [
                'name' => 'Forbidden User',
                'email' => 'forbidden@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'member',
            ]);

        $response->assertStatus(403);

        $this->assertDatabaseMissing('users', [
            'email' => 'forbidden@example.com',
        ]);
    }

    public function test_admin_can_update_user()
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $user = User::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/users/{$user->id}", [
                'name' => 'Updated Name',
                'email' => $user->email,
            ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_member_cannot_update_user()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);
        $user = User::factory()->create();

        $response = $this->actingAs($member, 'sanctum')
            ->putJson("/api/v1/users/{$user->id}", [
                'name' => 'Illegal Update',
                'email' => $user->email,
            ]);

        $response->assertStatus(403);

        // Confirm record was not modified
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => $user->name, // original name
        ]);
    }

    public function test_admin_can_delete_user()
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $user = User::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/users/{$user->id}");

        $response->assertStatus(200);

        $this->assertSoftDeleted('users', [
            'id' => $user->id,
        ]);
    }

    public function test_member_cannot_delete_user()
    {
        $member = User::factory()->create(['role' => UserRole::Member]);
        $user = User::factory()->create();

        $response = $this->actingAs($member, 'sanctum')
            ->deleteJson("/api/v1/users/{$user->id}");

        $response->assertStatus(403);

        // Ensure user is NOT soft deleted
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
        ]);
    }

    public function test_user_creation_validates_email_format()
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/users', [
                'name' => 'Test User',
                'email' => 'invalid-email',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_user_creation_requires_unique_email()
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $existingUser = User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/users', [
                'name' => 'Test User',
                'email' => 'existing@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }
}
