<?php

use App\Http\Controllers\HealthCheckController;
use App\Http\Middleware\AddSecurityHeaders;
use App\Http\Middleware\AssignRequestId;
use App\Http\Middleware\EnforceIdempotency;
use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\RequireFreshCredentials;
use App\Http\Middleware\TransactionalWrite;
use App\Http\Middleware\ValidateOrigin;
use App\Shared\Http\ProblemDetailsRenderer;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: static function (): void {
            Route::get('/ready', [HealthCheckController::class, 'ready']);

            Route::get('/docs', static function (): Response {
                abort_unless(app()->environment('local'), 404);

                return response()->view('swagger', [
                    'specRoute' => 'docs.openapi',
                    'allowRequests' => false,
                ]);
            })->name('docs.swagger');

            Route::get('/openapi.json', static function (): BinaryFileResponse {
                abort_unless(app()->environment('local'), 404);

                $spec = dirname(base_path(), 2).'/docs/api/openapi/business.inventory.openapi.json';
                abort_unless(is_readable($spec), 404);

                return response()->file($spec, ['Content-Type' => 'application/json']);
            })->name('docs.openapi');
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Only explicitly configured ingress IPs can supply these two forwarding headers.
        $middleware->trustProxies(headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO);
        // There is no login page here; signed-out requests render a 401 problem response.
        $middleware->redirectGuestsTo(null);
        $middleware->prepend([AddSecurityHeaders::class, AssignRequestId::class]);
        $middleware->append(ValidateOrigin::class);
        $middleware->alias([
            'fresh' => RequireFreshCredentials::class,
            'account.active' => EnsureAccountIsActive::class,
            'transactional' => TransactionalWrite::class,
        ]);
        $middleware->group('idempotent', [TransactionalWrite::class, EnforceIdempotency::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->report(function (QueryException $error): void {
            Log::error('database.operation_failed', ['sqlstate' => $error->getCode()]);
        })->stop();
        $exceptions->render(ProblemDetailsRenderer::render(...));
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
