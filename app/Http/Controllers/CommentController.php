<?php

namespace App\Http\Controllers;

use App\Http\Resources\CommentResource;
use App\Policies\CommentPolicy;
use App\Services\CommentService;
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
        if (!$this->policy->view($user, $post)) {
            abort(403, 'This action is unauthorized.');
        }

        return CommentResource::collection($service->getAll($user));
    }
}
