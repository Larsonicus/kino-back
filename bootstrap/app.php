<?php

use App\Http\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth' => Authenticate::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            return true;
        });

        $exceptions->respond(function (Response $response) {
            if ($response instanceof JsonResponse) {
                $response->setData(['data' => null] + $response->getData(true));
            }

            return $response;
        });

        $exceptions->renderable(function (NotFoundHttpException $e, Request $request) {
            return response()->json(['message' => 'Not Found!'], 404);
        });

        $exceptions->renderable(function (MethodNotAllowedHttpException $e, Request $request) {
            return response()->json([
                'message' => 'Method not allowed',
                'allowedMethods' => $e->getHeaders()['Allow'] ?? 'Unknown',
            ], 405);
        });

        $exceptions->renderable(function (UnauthorizedException $e, Request $request) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 403);
        });
    })->create();
