<?php

namespace App\Http\Controllers;

use App\Http\Requests\Post\StoreRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Policies\PostPolicy;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function __construct(private PostPolicy $policy)
    {
    }

    public function index(PostService $service, int $user): AnonymousResourceCollection
    {
        return PostResource::collection($service->getAll($user));
    }

    public function store(
        StoreRequest $request,
        PostService $service,
        int $user
    ): PostResource {
        return PostResource::make($service->create($user, $request->validated()));
    }

    public function show(PostService $service, int $user, int $post): PostResource
    {
        if (!$this->policy->view($user, $post)) {
            abort(403, 'This action is unauthorized.');
        }

        return PostResource::make($service->getById($post));
    }

    public function update(
        StoreRequest $request,
        PostService $service,
        int $user,
        int $post
    ): PostResource {
        if (!$this->policy->view($user, $post)) {
            abort(403, 'This action is unauthorized.');
        }

        return PostResource::make($service->update($post, $request->validated()));
    }

    public function destroy(
        PostService $service,
        int $user,
        int $post
    ): JsonResponse {
        if (!$this->policy->view($user, $post)) {
            abort(403, 'This action is unauthorized.');
        }

        if ($service->delete($post)) {
            return response()->json([
                'message' => 'Post successfully deleted'
            ]);
        }

        return response()->json([
            'message' => 'Couldn\'t delete post'
        ], 500);
    }
}
