<?php

declare(strict_types=1);

namespace App\Modules\Users\Http\Controllers;

use App\Common\Api\ApiResponse;
use App\Modules\Users\Http\Requests\CreateUserRequest;
use App\Modules\Users\Http\Requests\UpdateUserRequest;
use App\Modules\Users\Http\Resources\UserResource;
use App\Modules\Users\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class UserController
{
    public function __construct(private readonly UserService $users)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $users = UserResource::collection($this->users->list())->resolve($request);

        return ApiResponse::success($users);
    }

    public function store(CreateUserRequest $request): JsonResponse
    {
        $user = $this->users->create($request->validated());

        return ApiResponse::success(
            data: UserResource::make($user)->resolve($request),
            status: 201,
            message: 'User created.',
        );
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $user = $this->users->get($id);

        return ApiResponse::success(UserResource::make($user)->resolve($request));
    }

    public function update(UpdateUserRequest $request, string $id): JsonResponse
    {
        $user = $this->users->update($id, $request->validated());

        return ApiResponse::success(
            data: UserResource::make($user)->resolve($request),
            message: 'User updated.',
        );
    }

    public function destroy(string $id): JsonResponse
    {
        $this->users->delete($id);

        return ApiResponse::success(
            data: null,
            status: 200,
            message: 'User deleted.',
        );
    }
}
