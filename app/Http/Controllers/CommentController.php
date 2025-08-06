<?php

namespace App\Http\Controllers;

use App\Http\Requests\Comment\StoreRequest;
use App\Http\Resources\CommentResource;
use App\Http\Resources\PostResource;
use App\Policies\CommentPolicy;
use App\Services\CommentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CommentController extends Controller
{
    public function __construct(private CommentPolicy $policy)
    {
    }

    public function index(
        CommentService $service,
        int $user,
        int $post
    ): AnonymousResourceCollection {
        if (!$this->policy->index($user, $post)) {
            abort(403, 'This action is unauthorized.');
        }

        return CommentResource::collection($service->getAll($user));
    }

    public function store(
        StoreRequest $request,
        CommentService $service,
        int $user,
        int $post
    ): PostResource {
        if (!$this->policy->index($user, $post)) {
            abort(403, 'This action is unauthorized.');
        }

        return PostResource::make($service->create($user, $post, $request->validated()));
    }

    public function show(
        CommentService $service,
        int $user,
        int $post,
        int $comment
    ): CommentResource {
        if (!$this->policy->view($user, $post, $comment)) {
            abort(403, 'This action is unauthorized.');
        }

        return CommentResource::make($service->getById($comment));
    }

    public function update(
        StoreRequest $request,
        CommentService $service,
        int $user,
        int $post,
        int $comment
    ): PostResource {
        if (!$this->policy->view($user, $post, $comment)) {
            abort(403, 'This action is unauthorized.');
        }

        return PostResource::make($service->update($comment, $request->validated()));
    }

    public function destroy(
        CommentService $service,
        int $user,
        int $post,
        int $comment
    ): JsonResponse {
        if (!$this->policy->view($user, $post, $comment)) {
            abort(403, 'This action is unauthorized.');
        }

        if ($service->delete($comment)) {
            return response()->json([
                'message' => 'Comment successfully deleted',
            ]);
        }

        return response()->json([
            'message' => 'Couldn\'t delete comment',
        ], 500);
    }

    public function userComments(CommentService $service, int $user): AnonymousResourceCollection
    {
        return CommentResource::collection($service->getAllByUser($user));
    }

    public function postComments(CommentService $service, int $post): AnonymousResourceCollection
    {
        return CommentResource::collection($service->getAllByPost($post));
    }
}
