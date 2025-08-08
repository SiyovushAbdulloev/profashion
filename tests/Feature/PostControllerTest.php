<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TestCase;

class PostControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_user_posts()
    {
        $user = User::factory()->create();
        Post::factory()->count(3)->for($user)->create();

        $response = $this->getJson("/api/users/{$user->id}/posts");

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'body'],
                ],
            ]);
    }

    public function test_store_creates_post_for_user()
    {
        $user = User::factory()->create();

        $payload = ['body' => 'Test post body'];

        $response = $this->postJson("/api/users/{$user->id}/posts", $payload);

        $response->assertCreated()
            ->assertJson(fn(AssertableJson $json) =>
            $json->where('data.body', 'Test post body')
                ->has('data.id')
                ->etc()
            );

        $this->assertDatabaseHas('posts', [
            'body' => 'Test post body',
            'user_id' => $user->id,
        ]);
    }

    public function test_show_returns_post_if_authorized()
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();

        $response = $this->getJson("/api/users/{$user->id}/posts/{$post->id}");

        $response->assertOk()
            ->assertJsonPath('data.id', $post->id)
            ->assertJsonPath('data.body', $post->body);
    }

    public function test_update_edits_post_if_authorized()
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create([
            'body' => 'Old body'
        ]);

        $payload = ['body' => 'Updated body'];

        $response = $this->putJson("/api/users/{$user->id}/posts/{$post->id}", $payload);

        $response->assertOk()
            ->assertJsonPath('data.body', 'Updated body');

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'body' => 'Updated body',
        ]);
    }

    public function test_destroy_deletes_post_if_authorized()
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();

        $response = $this->deleteJson("/api/users/{$user->id}/posts/{$post->id}");

        $response->assertOk()
            ->assertJson(['message' => 'Post successfully deleted']);

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_unauthorized_access_returns_403()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $post = Post::factory()->for($user2)->create();

        $this->mock(\App\Policies\PostPolicy::class, function ($mock) {
            $mock->shouldReceive('view')->andReturn(false);
        });

        $response = $this->getJson("/api/users/{$user1->id}/posts/{$post->id}");

        $response->assertForbidden();
    }
}
