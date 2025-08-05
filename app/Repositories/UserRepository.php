<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Psr\Container\NotFoundExceptionInterface;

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

    public function getById(int $id): User|NotFoundExceptionInterface
    {
        return User::query()->findOrFail($id);
    }
}
