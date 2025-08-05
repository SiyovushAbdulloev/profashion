<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\StoreRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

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
}
