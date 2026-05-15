<?php

declare(strict_types=1);

namespace App\Common\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;

final class ApiResponse
{
    /**
     * @param array<string, mixed> $meta
     */
    public static function success(mixed $data = null, int $status = 200, ?string $message = null, array $meta = []): JsonResponse
    {
        $payload = [
            'ok' => true,
        ];

        if ($message !== null) {
            $payload['message'] = $message;
        }

        $payload['data'] = $data;

        if ($meta !== []) {
            $payload['meta'] = $meta;
        }

        $payload['requestId'] = self::requestId();

        return response()->json($payload, $status);
    }

    /**
     * @param array<string, mixed> $details
     */
    public static function error(string $code, string $message, int $status = 500, array $details = []): JsonResponse
    {
        $payload = [
            'ok' => false,
            'error' => [
                'code' => $code,
                'message' => $message,
            ],
            'requestId' => self::requestId(),
        ];

        if ($details !== []) {
            Arr::set($payload, 'error.details', $details);
        }

        return response()->json($payload, $status);
    }

    private static function requestId(): ?string
    {
        $request = request();

        return $request->attributes->get('request_id')
            ?? $request->headers->get('X-Request-Id');
    }
}
