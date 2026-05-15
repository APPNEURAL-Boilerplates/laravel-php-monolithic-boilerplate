<?php

declare(strict_types=1);

namespace App\Common\Exceptions;

use App\Common\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

final class ExceptionRenderer
{
    public static function render(Throwable $exception, Request $request): JsonResponse
    {
        if ($exception instanceof ValidationException) {
            return ApiResponse::error(
                code: 'VALIDATION_FAILED',
                message: 'The given data was invalid.',
                status: 422,
                details: $exception->errors(),
            );
        }

        if ($exception instanceof AppException) {
            return ApiResponse::error(
                code: $exception->errorCode,
                message: $exception->getMessage(),
                status: $exception->status,
                details: $exception->details,
            );
        }

        if ($exception instanceof MethodNotAllowedHttpException) {
            return ApiResponse::error(
                code: 'METHOD_NOT_ALLOWED',
                message: 'The requested HTTP method is not allowed for this endpoint.',
                status: 405,
            );
        }

        if ($exception instanceof NotFoundHttpException) {
            return ApiResponse::error(
                code: 'NOT_FOUND',
                message: 'The requested endpoint was not found.',
                status: 404,
            );
        }

        if ($exception instanceof HttpExceptionInterface) {
            return ApiResponse::error(
                code: 'HTTP_ERROR',
                message: $exception->getMessage() ?: 'HTTP error.',
                status: $exception->getStatusCode(),
            );
        }

        return ApiResponse::error(
            code: 'INTERNAL_SERVER_ERROR',
            message: config('app.debug') ? $exception->getMessage() : 'Unexpected server error.',
            status: 500,
        );
    }
}
