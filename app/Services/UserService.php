<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Psr\Container\NotFoundExceptionInterface;

class UserService
{
    public function __construct(private UserRepository $repository)
    {
    }

    public function getAll(): LengthAwarePaginator
    {
        return $this->repository->getAll();
    }

    public function create(array $data): User
    {
        return $this->repository->create($data);
    }

    public function getById(int $id): User|NotFoundExceptionInterface
    {
        return $this->repository->getById($id);
    }

    public function update(int $user, array $data): User
    {
        $user = $this->repository->getById($user);

        return $this->repository->update($data, $user);
    }

    public function delete(int $userId): bool
    {
        try {
            $user = $this->repository->getById($userId);

            return $this->repository->delete($user);
        } catch (NotFoundExceptionInterface $exception) {
            return false;
        }
    }
}
