<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService
{
    public function __construct(private UserRepository $repository)
    {
    }

    public function getAll(): LengthAwarePaginator
    {
        return $this->repository->getAll();
    }
}
