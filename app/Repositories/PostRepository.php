<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
class PostRepository
{
    public function getAll(User $user): LengthAwarePaginator
    {
        return $user->posts()->paginate();
    }
}
