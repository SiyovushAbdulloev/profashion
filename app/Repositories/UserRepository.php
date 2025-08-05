<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRepository
{
    public function getAll(): LengthAwarePaginator
    {
        return User::query()->paginate();
    }

    public function create(array $data): User
    {
        return User::query()->create($data);
    }
}
