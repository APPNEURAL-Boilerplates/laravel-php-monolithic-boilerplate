<?php

declare(strict_types=1);

namespace App\Modules\Root\Http\Controllers;

use App\Common\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

final class RootController
{
    public function __invoke(): JsonResponse
    {
        return ApiResponse::success([
            'name' => config('app.name'),
            'environment' => app()->environment(),
            'version' => '0.1.0',
        ]);
    }
}
