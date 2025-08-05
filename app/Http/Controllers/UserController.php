<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Services\UserService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    public function index(UserService $service): AnonymousResourceCollection
    {
        return UserResource::collection($service->getAll());
    }
}
