<?php

use App\Http\Controllers\HealthCheckController;
use App\Http\Middleware\AddSecurityHeaders;
use App\Http\Middleware\AssignRequestId;
use App\Http\Middleware\EnforceIdempotency;
use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\TransactionalWrite;
use App\Http\Middleware\ValidateOrigin;
use App\Http\Middleware\VerifyGateway;
use App\Shared\Http\ProblemDetailsRenderer;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: static function (): void {
            Route::get('/ready', [HealthCheckController::class, 'ready']);
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend([AddSecurityHeaders::class, VerifyGateway::class, AssignRequestId::class]);
        $middleware->append(ValidateOrigin::class);
        $middleware->alias([
            'account.active' => EnsureAccountIsActive::class,
            'transactional' => TransactionalWrite::class,
        ]);
        $middleware->group('idempotent', [TransactionalWrite::class, EnforceIdempotency::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(ProblemDetailsRenderer::render(...));
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
