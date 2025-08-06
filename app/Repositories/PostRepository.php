<?php

namespace App\Repositories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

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
}
