<?php

namespace App\Repositories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Psr\Container\NotFoundExceptionInterface;

class PostRepository
{
    public function getAll(User $user): LengthAwarePaginator
    {
        return $user->posts()->paginate();
    }

    public function create(User $user, array $data): Post
    {
        return $user->posts()->create($data);
    }

    public function getById(int $id): Post|NotFoundExceptionInterface
    {
        return Post::query()->findOrFail($id);
    }

    public function update(Post $post, array $data): Post
    {
        $post->update($data);

        return $post;
    }

    public function delete(Post $post): bool
    {
        try {
            $post->delete();

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
