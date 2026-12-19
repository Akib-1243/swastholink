<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payments\Controllers;

use App\Modules\Finance\Payments\Services\PaymentProviderEvents;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * The callback a payment gateway calls, not a browser: no session and no cookie.
 *
 * The gateway signs the raw body with the shared secret and sends
 * `X-Signature: sha256=<hex>`. An unsigned or wrongly signed call is refused
 * and nothing is stored, so a stranger cannot mark a payment as paid.
 */
final class PaymentProviderEventController
{
    private const int MAX_BYTES = 65536;

    public function store(Request $request, PaymentProviderEvents $events): JsonResponse
    {
        $secret = config('services.payments.webhook_secret');
        abort_unless(is_string($secret) && $secret !== '', 503, 'Payment callbacks are not set up.');
        $content = $request->getContent();
        abort_if(strlen($content) > self::MAX_BYTES, 413);
        $signature = (string) $request->header('X-Signature');
        abort_unless(hash_equals('sha256='.hash_hmac('sha256', $content, $secret), $signature), 401, 'The signature does not match.');

        $payload = json_decode($content, true, 32);
        abort_unless(is_array($payload), 400, 'Send a JSON object.');
        $event = Validator::make($payload, [
            'gateway' => ['required', 'string', 'max:32'],
            'eventRef' => ['required', 'string', 'max:190'],
            'eventType' => ['required', 'string', 'max:64'],
            'paymentReference' => ['required', 'string', 'max:190'],
            'occurredAt' => ['required', 'date'],
            'amountMinor' => ['sometimes', 'integer', 'min:0', 'max:1000000000000'],
            'currency' => ['sometimes', 'string', 'size:3', 'alpha'],
        ])->validate();

        // occurredAt is inside the signed body, so an old event is a replay and a future one is forged.
        $tolerance = max(0, (int) config('services.payments.webhook_tolerance_seconds', 300));
        $skew = abs(now()->getTimestamp() - CarbonImmutable::parse($event['occurredAt'])->getTimestamp());
        abort_if($tolerance > 0 && $skew > $tolerance, 422, 'The event timestamp is outside the accepted window.');

        $record = DB::transaction(fn () => $events->receive($event, $payload, hash('sha256', $content)));

        return response()->json([
            'id' => $record->id,
            'outcome' => $record->processed_outcome,
        ], 201);
    }
}
