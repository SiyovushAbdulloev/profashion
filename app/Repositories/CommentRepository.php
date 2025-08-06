<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class CommentRepository
{
    public function getAll(User $user): LengthAwarePaginator
    {
        return $user->comments()->paginate();
    }
}
