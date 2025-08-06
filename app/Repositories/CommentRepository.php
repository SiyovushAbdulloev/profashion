<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class CommentRepository
{
    public function getAll(User $user): LengthAwarePaginator
    {
        return $user->comments()->paginate();
    }

    public function create(User $user, array $data): Comment
    {
        return $user->comments()->create($data);
    }
}
