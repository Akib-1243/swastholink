<?php

namespace App\Http\Controllers;

use App\Http\Middleware\VerifyGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Throwable;

final class HealthCheckController extends Controller
{
    public function health(): JsonResponse
    {
        return response()->json(['status' => 'ok']);
    }

    public function live(): JsonResponse
    {
        return response()->json(['status' => 'live']);
    }

    public function ready(): JsonResponse
    {
        try {
            if (config('app.require_gateway') && VerifyGateway::configuredSecret() === null) {
                return response()->json(['status' => 'unavailable'], 503);
            }
            if (config('app.env') === 'production') {
                app('encrypter');
                $url = (string) config('app.url');
                $localDemo = in_array($url, ['http://localhost:8080', 'http://127.0.0.1:8080'], true);
                if ((! $localDemo && (! str_starts_with($url, 'https://') || ! config('session.secure')))
                    || ! config('session.http_only') || ! config('session.encrypt') || config('session.domain')
                    || config('session.driver') !== 'database' || DB::getDriverName() !== 'pgsql') {
                    return response()->json(['status' => 'unavailable'], 503);
                }
            }
            DB::connection()->select('select 1');
            if (config('session.driver') === 'database') {
                DB::table(config('session.table'))->limit(1)->value('id');
            }

            $cacheDriver = config('cache.stores.'.config('cache.default').'.driver', config('cache.default'));
            $queueDriver = config('queue.connections.'.config('queue.default').'.driver', config('queue.default'));
            if ($cacheDriver === 'database') {
                DB::table(config('cache.stores.'.config('cache.default').'.table'))->limit(1)->value('key');
            }
            if ($cacheDriver === 'redis' || $queueDriver === 'redis' || config('session.driver') === 'redis') {
                Redis::connection()->ping();
            }
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(['status' => 'unavailable'], 503);
        }

        return response()->json(['status' => 'ready']);
    }
}
