<?php

use App\Exceptions\AddressNotFoundException;
use App\Exceptions\ErrorContactNotFoundException;
use App\Exceptions\ErrorInvalidateTokenException;
use App\Exceptions\InvalidCredentialsException;
use App\Exceptions\UserAlreadyExistsException;
use App\Exceptions\UserNotFoundException;
use App\Http\Middleware\JwtMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__ . '/../routes/api.php',
        web: __DIR__ . '/../routes/web.php',
        apiPrefix: "api",
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth' => JwtMiddleware::class
        ]);
        $middleware->validateCsrfTokens(except: [
            '/api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->renderable(function (UserAlreadyExistsException $e, $request) {
            return response()->json([
                'errors' => [
                    'email' => $e->getMessage()
                ]
            ], 400);
        });


        $exceptions->renderable(function (AddressNotFoundException $e, $request) {
            return response()->json([
                'errors' => [
                    'address' => $e->getMessage()
                ]
            ], 400);
        });


        $exceptions->renderable(function (ErrorContactNotFoundException $e, $request) {
            return response()->json([
                'errors' => [
                    'contact' => $e->getMessage()
                ]
            ], 400);
        });


        $exceptions->renderable(function (UserNotFoundException $e, $request) {
            return response()->json([
                'errors' => [
                    'user' => $e->getMessage()
                ]
            ], 400);
        });

        $exceptions->renderable(function (ErrorInvalidateTokenException $e, $request) {
            return response()->json([
                'errors' => [
                    'token' => $e->getMessage()
                ]
            ], 400);
        });

        // Tangani InvalidCredentialsException
        $exceptions->renderable(function (InvalidCredentialsException $e, $request) {
            return response()->json([
                'errors' => [
                    'credentials' => $e->getMessage()
                ]
            ], 401);
        });
    })->create();
