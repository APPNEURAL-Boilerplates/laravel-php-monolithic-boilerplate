<?php

declare(strict_types=1);

namespace App\Modules\Users\Services;

use App\Common\Exceptions\AppException;
use App\Modules\Users\Models\User;
use App\Modules\Users\Repositories\UserRepository;

final class UserService
{
    public function __construct(private readonly UserRepository $users)
    {
    }

    /**
     * @return list<User>
     */
    public function list(): array
    {
        return $this->users->all();
    }

    public function get(string $id): User
    {
        return $this->users->find($id) ?? throw new AppException(
            errorCode: 'USER_NOT_FOUND',
            message: 'User not found.',
            status: 404,
        );
    }

    /**
     * @param array{name: string, email: string} $data
     */
    public function create(array $data): User
    {
        return $this->users->create($data);
    }

    /**
     * @param array{name?: string, email?: string} $data
     */
    public function update(string $id, array $data): User
    {
        return $this->users->update($id, $data) ?? throw new AppException(
            errorCode: 'USER_NOT_FOUND',
            message: 'User not found.',
            status: 404,
        );
    }

    public function delete(string $id): void
    {
        $deleted = $this->users->delete($id);

        if (! $deleted) {
            throw new AppException(
                errorCode: 'USER_NOT_FOUND',
                message: 'User not found.',
                status: 404,
            );
        }
    }
}
