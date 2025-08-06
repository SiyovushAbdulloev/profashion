<?php

namespace App\Policies;

use App\Repositories\PostRepository;

class CommentPolicy
{
    public function __construct(private PostRepository $repository)
    {
    }

    public function index(int $user, int $post): bool
    {
        $post = $this->repository->getById($post);

        return $post->user_id === $user;
    }

    public function view(int $user, int $post, $comment): bool
    {
        $post = $this->repository->getById($post);

        return $post->user_id === $user and $post->comments()->where('id', $comment)->exists();
    }
}
