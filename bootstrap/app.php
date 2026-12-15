<?php

use App\Http\Middleware\RequireSandbox;
use App\Http\Middleware\UseSandbox;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api/v2',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Heroku terminates TLS at its router.
        $middleware->trustProxies(at: '*');

        // X-Sandbox-Token routes a request to its private sandbox database.
        $middleware->api(append: [UseSandbox::class]);
        $middleware->alias(['sandbox.required' => RequireSandbox::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $isApi = fn (Request $request): bool => $request->is('api/*');

        $exceptions->render(function (ModelNotFoundException $e, Request $request) use ($isApi) {
            if ($isApi($request)) {
                return response()->json(['status' => 404, 'message' => 'Resource not found'], 404);
            }
        });

        $exceptions->render(function (ValidationException $e, Request $request) use ($isApi) {
            if ($isApi($request)) {
                return response()->json([
                    'status' => 422,
                    'message' => $e->getMessage(),
                    'errors' => $e->errors(),
                ], 422);
            }
        });

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) use ($isApi) {
            if ($isApi($request)) {
                $status = $e->getStatusCode();
                $message = $status === 404 ? 'Resource not found' : ($e->getMessage() ?: 'HTTP error');

                return response()->json(['status' => $status, 'message' => $message], $status, $e->getHeaders());
            }
        });

        $exceptions->render(function (Throwable $e, Request $request) use ($isApi) {
            if ($isApi($request)) {
                return response()->json([
                    'status' => 500,
                    'message' => config('app.debug') ? $e->getMessage() : 'Server error',
                ], 500);
            }
        });
    })->create();
