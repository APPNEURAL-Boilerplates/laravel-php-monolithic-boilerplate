<?php

declare(strict_types=1);

namespace App\Modules\Users\Repositories;

use App\Modules\Users\Models\User;

interface UserRepository
{
    /**
     * @return list<User>
     */
    public function all(): array;

    public function find(string $id): ?User;

    /**
     * @param array{name: string, email: string} $data
     */
    public function create(array $data): User;

    /**
     * @param array{name?: string, email?: string} $data
     */
    public function update(string $id, array $data): ?User;

    public function delete(string $id): bool;
}
