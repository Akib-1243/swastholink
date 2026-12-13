<?php

namespace App\Http\Controllers;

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
            DB::connection()->select('select 1');

            $cacheDriver = config('cache.stores.'.config('cache.default').'.driver', config('cache.default'));
            $queueDriver = config('queue.connections.'.config('queue.default').'.driver', config('queue.default'));
            if ($cacheDriver === 'redis' || $queueDriver === 'redis') {
                Redis::connection()->ping();
            }
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(['status' => 'unavailable'], 503);
        }

        return response()->json(['status' => 'ready']);
    }
}
