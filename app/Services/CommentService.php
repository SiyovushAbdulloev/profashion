<?php

namespace App\Services;

use App\Models\Comment;
use App\Repositories\CommentRepository;
use App\Repositories\UserRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Psr\Container\NotFoundExceptionInterface;

class CommentService
{
    public function __construct(private CommentRepository $repository, private UserRepository $userRepository)
    {
    }

    public function getAll(int $user): LengthAwarePaginator
    {
        return $this->repository->getAll($this->userRepository->getById($user));
    }

    public function getAllByUser(int $user): LengthAwarePaginator
    {
        return $this->repository->getAllByUser($user);
    }

    public function create(int $user, int $post, array $data): Comment
    {
        $data['post_id'] = $post;

        return $this->repository->create($this->userRepository->getById($user), $data);
    }

    public function getById(int $id): Comment|NotFoundExceptionInterface
    {
        return $this->repository->getById($id);
    }

    public function update(int $comment, array $data): Comment
    {
        $comment = $this->repository->getById($comment);

        return $this->repository->update($comment, $data);
    }

    public function delete(int $commentId): bool
    {
        try {
            $comment = $this->repository->getById($commentId);

            return $this->repository->delete($comment);
        } catch (NotFoundExceptionInterface $exception) {
            return false;
        }
    }
}
