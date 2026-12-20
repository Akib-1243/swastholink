<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Jobs;

use App\Modules\Interoperability\IntegrationGateway\Models\InboundMessage;
use Illuminate\Foundation\Bus\Dispatchable;

/** A message that is still waiting holds medical data, so it is not kept for long (gap G-19). */
final class PurgeInboundMessagePayloads
{
    use Dispatchable;

    public function handle(): void
    {
        InboundMessage::query()->whereNotNull('payload')->where('received_at', '<=', now()->subDays(InboundMessage::PAYLOAD_DAYS))->update(['payload' => null]);
    }
}
