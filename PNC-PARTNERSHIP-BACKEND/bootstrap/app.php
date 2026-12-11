<?php

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            \Illuminate\Http\Middleware\HandleCors::class,
        ]);

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);

        $middleware->trustHosts(at: function () {
            return [env('APP_URL')];
        });
    })
    ->withSchedule(function (\Illuminate\Console\Scheduling\Schedule $schedule): void {
        $schedule->command('app:send-expiration-reminders')->daily();
        $schedule->command('app:update-expiring-statuses')->daily();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        // ------------------------------------------------------------------
        // 401 – Unauthenticated
        // ------------------------------------------------------------------
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authenticated. Please login first to access this resource.',
            ], 401);
        });

        // ------------------------------------------------------------------
        // 403 – Forbidden / Authorization
        // ------------------------------------------------------------------
        $forbiddenMessage = 'Access denied. You do not have the required permission to perform this action.';

        $exceptions->render(function (UnauthorizedException $e, Request $request) use ($forbiddenMessage) {
            return response()->json([
                'success' => false,
                'message' => $forbiddenMessage,
            ], 403);
        });

        $exceptions->render(function (AuthorizationException $e, Request $request) use ($forbiddenMessage) {
            return response()->json([
                'success' => false,
                'message' => $forbiddenMessage,
            ], 403);
        });

        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) use ($forbiddenMessage) {
            return response()->json([
                'success' => false,
                'message' => $forbiddenMessage,
            ], 403);
        });

        // ------------------------------------------------------------------
        // 404 – Model not found (e.g. route-model binding failure)
        // ------------------------------------------------------------------
        $exceptions->render(function (ModelNotFoundException $e, Request $request) {
            $model = class_basename($e->getModel());

            return response()->json([
                'success' => false,
                'message' => "The requested {$model} was not found.",
            ], 404);
        });

        // ------------------------------------------------------------------
        // 404 – Route not found
        // ------------------------------------------------------------------
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            return response()->json([
                'success' => false,
                'message' => 'The requested resource was not found.',
            ], 404);
        });

        // ------------------------------------------------------------------
        // 405 – Method not allowed
        // ------------------------------------------------------------------
        $exceptions->render(function (MethodNotAllowedHttpException $e, Request $request) {
            $method = $request->method();

            return response()->json([
                'success' => false,
                'message' => "The {$method} method is not supported for this endpoint.",
            ], 405);
        });

        // ------------------------------------------------------------------
        // 422 – Validation failure
        // ------------------------------------------------------------------
        $exceptions->render(function (ValidationException $e, Request $request) {
            logger()->warning('Validation failed', [
                'errors' => $e->errors(),
                'input' => $request->except(['file', 'password']),
                'url' => $request->fullUrl(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'The given data was invalid.',
                'errors' => $e->errors(),
            ], 422);
        });

        // ------------------------------------------------------------------
        // 429 – Too many requests (rate limiting)
        // ------------------------------------------------------------------
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            return response()->json([
                'success' => false,
                'message' => 'Too many requests. Please try again later.',
            ], 429);
        });

        // ------------------------------------------------------------------
        // 500 – Database query error
        // ------------------------------------------------------------------
        $exceptions->render(function (QueryException $e, Request $request) {
            // Always log the real error so it's not lost
            logger()->error('Database query error: '.$e->getMessage(), [
                'sql' => $e->getSql(),
                'bindings' => $e->getBindings(),
            ]);

            $message = 'An unexpected database error occurred. Please try again later.';

            // Expose the real error in debug / local environment
            if (config('app.debug') && app()->environment('local')) {
                $message = $e->getMessage();
            }

            return response()->json([
                'success' => false,
                'message' => $message,
            ], 500);
        });

        // ------------------------------------------------------------------
        // 500 – Catch-all fallback for any other exception
        // ------------------------------------------------------------------
        $exceptions->render(function (Throwable $e, Request $request) {
            $message = 'An unexpected error occurred. Please try again later.';

            // Only expose the real error in debug / local environment
            if (config('app.debug') && app()->environment('local')) {
                $message = $e->getMessage();
            }

            return response()->json([
                'success' => false,
                'message' => $message,
            ], 500);
        });
    })->create();
