<?php

use App\Common\Api\ApiResponse;
use App\Modules\Health\Http\Controllers\HealthController;
use App\Modules\Root\Http\Controllers\RootController;
use Illuminate\Support\Facades\Route;

Route::get('/', RootController::class);
Route::get('/health', HealthController::class);

Route::fallback(fn () => ApiResponse::error(
    code: 'NOT_FOUND',
    message: 'The requested endpoint was not found.',
    status: 404,
));
