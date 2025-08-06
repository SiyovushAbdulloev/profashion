<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\StoreRequest;
use App\Http\Requests\User\UpdateRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function index(UserService $service): AnonymousResourceCollection
    {
        return UserResource::collection($service->getAll());
    }

    public function store(StoreRequest $request, UserService $service): UserResource
    {
        return UserResource::make($service->create($request->validated()));
    }

    public function show(UserService $service, int $user): UserResource
    {
        return UserResource::make($service->getById($user));
    }

    public function update(
        UpdateRequest $request,
        UserService $service,
        int $user
    ): UserResource {
        return UserResource::make($service->update($user, $request->validated()));
    }

    public function destroy(UserService $service, int $user): JsonResponse
    {
        if ($service->delete($user)) {
            return response()->json([
                'message' => 'User successfully deleted'
            ]);
        }

        return response()->json([
            'message' => 'Couldn\'t delete user'
        ], 500);
    }
}
