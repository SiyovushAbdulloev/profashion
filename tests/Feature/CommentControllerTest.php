<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_comments_for_user_and_post()
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();

        Comment::factory()->count(5)->for($user)->for($post)->create();

        $response = $this->getJson("/api/users/{$user->id}/posts/{$post->id}/comments");

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'body']],
                'links',
                'meta',
            ]);
    }

    public function test_store_creates_comment_for_user_and_post()
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();

        $payload = [
            'body' => 'This is a comment body',
        ];

        $response = $this->postJson("/api/users/{$user->id}/posts/{$post->id}/comments", $payload);

        $response->assertCreated()
            ->assertJsonPath('data.body', 'This is a comment body');

        $this->assertDatabaseHas('comments', [
            'body' => 'This is a comment body',
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
    }

    public function test_show_returns_comment()
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();
        $comment = Comment::factory()->for($user)->for($post)->create();

        $response = $this->getJson("/api/users/{$user->id}/posts/{$post->id}/comments/{$comment->id}");

        $response->assertOk()
            ->assertJsonPath('data.id', $comment->id)
            ->assertJsonPath('data.body', $comment->body);
    }

    public function test_update_modifies_comment()
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();
        $comment = Comment::factory()->for($user)->for($post)->create();

        $payload = [
            'body' => 'Updated comment body',
        ];

        $response = $this->putJson("/api/users/{$user->id}/posts/{$post->id}/comments/{$comment->id}", $payload);

        $response->assertOk()
            ->assertJsonPath('data.body', 'Updated comment body');

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'body' => 'Updated comment body',
        ]);
    }

    public function test_destroy_deletes_comment()
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();
        $comment = Comment::factory()->for($user)->for($post)->create();

        $response = $this->deleteJson("/api/users/{$user->id}/posts/{$post->id}/comments/{$comment->id}");

        $response->assertOk()
            ->assertJson([
                'message' => 'Comment successfully deleted',
            ]);

        $this->assertDatabaseMissing('comments', [
            'id' => $comment->id,
        ]);
    }

    public function test_userComments_returns_paginated_comments_by_user()
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();
        Comment::factory()->count(3)->for($user)->for($post)->create();

        $response = $this->getJson("/api/users/{$user->id}/comments");

        $response->assertOk()
            ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_postComments_returns_paginated_comments_by_post()
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create();
        Comment::factory()->count(3)->for($user)->for($post)->create();

        $response = $this->getJson("/api/posts/{$post->id}/comments");

        $response->assertOk()
            ->assertJsonStructure(['data', 'links', 'meta']);
    }
}
