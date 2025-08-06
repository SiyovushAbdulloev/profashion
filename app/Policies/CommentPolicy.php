<?php

namespace App\Policies;

use App\Repositories\PostRepository;

class CommentPolicy
{
    public function __construct(private PostRepository $repository)
    {
    }

    public function view(int $user, int $post): bool
    {
        $post = $this->repository->getById($post);

        return $post->user_id === $user;
    }
}
