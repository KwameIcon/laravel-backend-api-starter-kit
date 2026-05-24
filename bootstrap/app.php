<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Support\ApiResponse;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        // web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/V1/api.php',
        apiPrefix: '',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Prepend ForceJsonResponse to ensure all responses are JSON
        $middleware->prepend(App\Http\Middleware\ForceJsonResponse::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Validation errors
        $exceptions->render(function (Illuminate\Validation\ValidationException $e) {
            return ApiResponse::error(
                message: 'Validation Failed',
                status: 422,
                errors: $e->errors()
            );
        });

        // Model not found errors
        $exceptions->render(function (Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return ApiResponse::error(
                message: 'Resource Not Found',
                status: 404
            );
        });

        // Handle 404 Not Found for undefined routes
        $exceptions->render(function (Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e) {
            return ApiResponse::error(
                message: 'Endpoint Not Found',
                status: 404
            );
        });

        // Handle 405 Method Not Allowed
        $exceptions->render(function (Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException $e) {
            return ApiResponse::error(
                message: 'Method Not Allowed',
                status: 405
            );
        });

        // Handle Authentication exceptions
        $exceptions->render(function (Illuminate\Auth\AuthenticationException $e) {
            return ApiResponse::error(
                message: 'Unauthenticated',
                status: 401
            );
        });

        // Generic exception handler for all other exceptions
        $exceptions->render(function (Throwable $e) {
            Log::error('Unexpected error: '.$e->getMessage(), ['exception' => $e]);
            return ApiResponse::error(
                message: 'An unexpected error occurred',
                status: 500
            );
        });


        // Force JSON response for all exceptions
        $exceptions->shouldRenderJsonWhen(fn() => true);
    })->create();
