<?php

namespace App\Services;

use App\Repositories\PostRepository;
use App\Repositories\UserRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class PostService
{
    public function __construct(private PostRepository $repository, private UserRepository $userRepository)
    {
    }

    public function getAll(int $user): LengthAwarePaginator
    {
        return $this->repository->getAll($this->userRepository->getById($user));
    }
}
