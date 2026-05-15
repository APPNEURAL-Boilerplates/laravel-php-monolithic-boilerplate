<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class UserApiTest extends TestCase
{
    public function test_it_lists_users(): void
    {
        $this->getJson('/api/v1/users')
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonStructure([
                'ok',
                'data' => [
                    '*' => ['id', 'name', 'email', 'createdAt', 'updatedAt'],
                ],
                'requestId',
            ]);
    }

    public function test_it_creates_user(): void
    {
        $this->postJson('/api/v1/users', [
            'name' => 'Katherine Johnson',
            'email' => 'katherine@example.com',
        ])
            ->assertCreated()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('message', 'User created.')
            ->assertJsonPath('data.name', 'Katherine Johnson')
            ->assertJsonPath('data.email', 'katherine@example.com');
    }

    public function test_it_validates_create_user_payload(): void
    {
        $this->postJson('/api/v1/users', [
            'name' => 'A',
            'email' => 'not-an-email',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('ok', false)
            ->assertJsonPath('error.code', 'VALIDATION_FAILED');
    }

    public function test_it_returns_404_for_unknown_user(): void
    {
        $this->getJson('/api/v1/users/missing-id')
            ->assertNotFound()
            ->assertJsonPath('ok', false)
            ->assertJsonPath('error.code', 'USER_NOT_FOUND');
    }

    public function test_it_returns_404_for_unknown_route(): void
    {
        $this->getJson('/api/v1/does-not-exist')
            ->assertNotFound()
            ->assertJsonPath('ok', false)
            ->assertJsonPath('error.code', 'NOT_FOUND');
    }

    public function test_it_returns_405_for_unsupported_method(): void
    {
        $this->putJson('/api/v1/users')
            ->assertStatus(405)
            ->assertJsonPath('ok', false)
            ->assertJsonPath('error.code', 'METHOD_NOT_ALLOWED');
    }
}
