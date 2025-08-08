<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_users()
    {
        User::factory()->count(5)->create();

        $response = $this->getJson('/api/users');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'email'],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_store_creates_user_with_valid_data()
    {
        $payload = [
            'name'                  => 'John Doe',
            'email'                 => 'john@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->postJson('/api/users', $payload);

        $response->assertCreated()
            ->assertJson(fn(AssertableJson $json) => $json->where('data.name', 'John Doe')
                ->where('data.email', 'john@example.com')
                ->missing('data.password')
                ->etc()
            );

        $this->assertDatabaseHas('users', [
            'name'  => 'John Doe',
            'email' => 'john@example.com',
        ]);
    }

    public function test_store_fails_with_invalid_data()
    {
        $response = $this->postJson('/api/users', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_show_returns_specific_user()
    {
        $user = User::factory()->create();

        $response = $this->getJson("/api/users/{$user->id}");

        $response->assertOk()
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_show_returns_404_if_user_not_found()
    {
        $response = $this->getJson('/api/users/999');

        $response->assertNotFound();
    }

    public function test_update_updates_user_with_valid_data()
    {
        $user = User::factory()->create();

        $payload = [
            'name'                  => 'Updated Name',
            'email'                 => 'updated@example.com',
            'password'              => 'newpassword',
            'password_confirmation' => 'newpassword',
        ];

        $response = $this->putJson("/api/users/{$user->id}", $payload);

        $response->assertOk()
            ->assertJsonPath('data.name', 'Updated Name')
            ->assertJsonPath('data.email', 'updated@example.com');

        $this->assertDatabaseHas('users', [
            'id'    => $user->id,
            'name'  => 'Updated Name',
            'email' => 'updated@example.com',
        ]);
    }

    public function test_update_fails_with_invalid_data()
    {
        $user = User::factory()->create();

        $response = $this->putJson("/api/users/{$user->id}", [
            'name'                  => '',
            'email'                 => 'not-an-email',
            'password'              => 'short',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_destroy_deletes_user()
    {
        $user = User::factory()->create();

        $response = $this->deleteJson("/api/users/{$user->id}");

        $response->assertOk()
            ->assertJson([
                'message' => 'User successfully deleted',
            ]);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_destroy_returns_404_if_user_not_found()
    {
        $response = $this->deleteJson('/api/users/999');

        $response->assertStatus(404);
    }
}
