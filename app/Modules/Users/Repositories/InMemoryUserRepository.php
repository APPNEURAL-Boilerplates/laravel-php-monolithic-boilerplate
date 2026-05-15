<?php

declare(strict_types=1);

namespace App\Modules\Users\Repositories;

use App\Common\Exceptions\AppException;
use App\Modules\Users\Models\User;
use Illuminate\Support\Str;

final class InMemoryUserRepository implements UserRepository
{
    /** @var array<string, User> */
    private static array $users = [];

    public function __construct()
    {
        $this->seed();
    }

    /**
     * @return list<User>
     */
    public function all(): array
    {
        return array_values(self::$users);
    }

    public function find(string $id): ?User
    {
        return self::$users[$id] ?? null;
    }

    /**
     * @param array{name: string, email: string} $data
     */
    public function create(array $data): User
    {
        $email = strtolower($data['email']);
        $this->ensureEmailAvailable($email);

        $now = now()->toISOString();
        $user = new User(
            id: (string) Str::uuid(),
            name: $data['name'],
            email: $email,
            createdAt: $now,
            updatedAt: $now,
        );

        self::$users[$user->id] = $user;

        return $user;
    }

    /**
     * @param array{name?: string, email?: string} $data
     */
    public function update(string $id, array $data): ?User
    {
        $existing = $this->find($id);

        if ($existing === null) {
            return null;
        }

        $email = array_key_exists('email', $data) ? strtolower((string) $data['email']) : $existing->email;

        if ($email !== $existing->email) {
            $this->ensureEmailAvailable($email, exceptId: $id);
        }

        $updated = new User(
            id: $existing->id,
            name: array_key_exists('name', $data) ? (string) $data['name'] : $existing->name,
            email: $email,
            createdAt: $existing->createdAt,
            updatedAt: now()->toISOString(),
        );

        self::$users[$id] = $updated;

        return $updated;
    }

    public function delete(string $id): bool
    {
        if (! array_key_exists($id, self::$users)) {
            return false;
        }

        unset(self::$users[$id]);

        return true;
    }

    private function ensureEmailAvailable(string $email, ?string $exceptId = null): void
    {
        foreach (self::$users as $id => $user) {
            if ($id !== $exceptId && $user->email === $email) {
                throw new AppException(
                    errorCode: 'USER_EMAIL_TAKEN',
                    message: 'A user with this email already exists.',
                    status: 409,
                );
            }
        }
    }

    private function seed(): void
    {
        if (self::$users !== []) {
            return;
        }

        $now = now()->toISOString();

        $users = [
            new User(
                id: '11111111-1111-4111-8111-111111111111',
                name: 'Ada Lovelace',
                email: 'ada@example.com',
                createdAt: $now,
                updatedAt: $now,
            ),
            new User(
                id: '22222222-2222-4222-8222-222222222222',
                name: 'Grace Hopper',
                email: 'grace@example.com',
                createdAt: $now,
                updatedAt: $now,
            ),
        ];

        foreach ($users as $user) {
            self::$users[$user->id] = $user;
        }
    }
}
