<?php

namespace App\Services;

use App\Models\Post;
use App\Repositories\PostRepository;
use App\Repositories\UserRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Psr\Container\NotFoundExceptionInterface;

class PostService
{
    public function __construct(private PostRepository $repository, private UserRepository $userRepository)
    {
    }

    public function getAll(int $user): LengthAwarePaginator
    {
        return $this->repository->getAll($this->userRepository->getById($user));
    }

    public function create(int $user, array $data): Post
    {
        return $this->repository->create($this->userRepository->getById($user), $data);
    }

    public function getById(int $id): Post|NotFoundExceptionInterface
    {
        return $this->repository->getById($id);
    }

    public function update(int $post, array $data): Post
    {
        $post = $this->repository->getById($post);

        return $this->repository->update($post, $data);
    }

    public function delete(int $postId): bool
    {
        try {
            $post = $this->repository->getById($postId);

            return $this->repository->delete($post);
        } catch (NotFoundExceptionInterface $exception) {
            return false;
        }
    }
}
