<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\Synchronization\Services;

use App\Modules\Interoperability\ConnectionManagement\Models\IntegrationConnection;
use App\Modules\Interoperability\DataExchange\Models\Exchange;
use App\Modules\Interoperability\DataExchange\Services\ExchangeService;
use App\Modules\Interoperability\Synchronization\Enums\SynchronizationStatus;
use App\Modules\Interoperability\Synchronization\Models\SynchronizationRun;
use Illuminate\Http\Request;

/** Works on a list of exchanges, oldest first, and keeps how it went. */
final class SynchronizationService
{
    public function __construct(private ExchangeService $exchanges) {}

    /**
     * @param  iterable<Exchange>  $exchanges
     */
    public function run(Request $request, IntegrationConnection $connection, iterable $exchanges): SynchronizationRun
    {
        $cursor = SynchronizationRun::query()->where('connection_id', $connection->id)->whereNotNull('cursor_after')->orderByDesc('started_at')->orderByDesc('id')->value('cursor_after');
        $run = SynchronizationRun::query()->create(['connection_id' => $connection->id, 'status' => SynchronizationStatus::Running, 'cursor_before' => $cursor, 'started_at' => now()]);

        $count = 0;
        $imported = 0;
        foreach ($exchanges as $exchange) {
            $count++;
            if ($this->exchanges->process($request, $connection, $exchange)) {
                $imported++;
                $cursor = $exchange->id;
            }
        }
        $run->update(['status' => $imported === $count ? SynchronizationStatus::Completed : SynchronizationStatus::Failed,
            'cursor_after' => $cursor, 'exchange_count' => $count, 'imported_count' => $imported, 'finished_at' => now()]);

        return $run;
    }
}
