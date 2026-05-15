<?php

declare(strict_types=1);

namespace App\Modules\Health\Http\Controllers;

use App\Common\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

final class HealthController
{
    public function __invoke(): JsonResponse
    {
        return ApiResponse::success([
            'status' => 'healthy',
            'timestamp' => now()->toISOString(),
        ]);
    }
}
