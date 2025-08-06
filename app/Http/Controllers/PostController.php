<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostResource;
use App\Services\PostService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PostController extends Controller
{
    public function index(PostService $service, int $user): AnonymousResourceCollection
    {
        return PostResource::collection($service->getAll($user));
    }
}
