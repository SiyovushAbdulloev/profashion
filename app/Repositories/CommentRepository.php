<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Psr\Container\NotFoundExceptionInterface;

class CommentRepository
{
    public function getAll(User $user): LengthAwarePaginator
    {
        return $user->comments()->paginate();
    }

    public function getAllByUser(User $user): LengthAwarePaginator
    {
        return $user->comments()->paginate();
    }

    public function getAllByPost(Post $post): LengthAwarePaginator
    {
        return $post->comments()->paginate();
    }

    public function create(User $user, array $data): Comment
    {
        return $user->comments()->create($data);
    }

    public function getById(int $id): Comment|NotFoundExceptionInterface
    {
        return Comment::query()->findOrFail($id);
    }

    public function update(Comment $comment, array $data): Comment
    {
        $comment->update($data);

        return $comment;
    }

    public function delete(Comment $comment): bool
    {
        try {
            $comment->delete();

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
