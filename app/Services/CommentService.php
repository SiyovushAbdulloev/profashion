<?php

namespace App\Services;

use App\Repositories\CommentRepository;
use App\Repositories\UserRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class CommentService
{
    public function __construct(private CommentRepository $repository, private UserRepository $userRepository)
    {
    }

    public function getAll(int $user): LengthAwarePaginator
    {
        return $this->repository->getAll($this->userRepository->getById($user));
    }
}
