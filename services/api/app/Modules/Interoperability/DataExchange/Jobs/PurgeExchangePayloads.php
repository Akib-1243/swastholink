<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataExchange\Jobs;

use App\Modules\Interoperability\DataExchange\Models\Exchange;
use Illuminate\Foundation\Bus\Dispatchable;

/** A bundle that could not be imported holds medical data, so it is not kept for long. */
final class PurgeExchangePayloads
{
    use Dispatchable;

    public function handle(): void
    {
        Exchange::query()->whereNotNull('payload')->where('received_at', '<=', now()->subDays(Exchange::PAYLOAD_DAYS))->update(['payload' => null]);
    }
}
