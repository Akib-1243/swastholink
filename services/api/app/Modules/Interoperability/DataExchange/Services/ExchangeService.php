<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataExchange\Services;

use App\Integrations\Healthcare\Protocols\FHIR\FhirException;
use App\Modules\Interoperability\ConnectionManagement\Models\IntegrationConnection;
use App\Modules\Interoperability\DataExchange\Enums\ExchangeErrorCode;
use App\Modules\Interoperability\DataExchange\Enums\ExchangeStatus;
use App\Modules\Interoperability\DataExchange\Models\Exchange;
use App\Modules\Interoperability\DataTransformation\Services\FhirBundleImporter;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

/** Takes in a bundle and works on it. The bundle is imported completely or not at all. */
final class ExchangeService
{
    public function __construct(private FhirBundleImporter $importer, private AuditService $audit) {}

    /**
     * The same key with the same content returns the first exchange, so a sender can repeat safely.
     *
     * @return array{Exchange, bool} The exchange, and whether it is new.
     */
    public function receive(Request $request, IntegrationConnection $connection, string $key, string $bundle): array
    {
        return DB::transaction(function () use ($request, $connection, $key, $bundle): array {
            // Locking the connection makes a repeated request see the first one.
            IntegrationConnection::query()->whereKey($connection->id)->lockForUpdate()->sole();
            $digest = hash('sha256', $bundle);
            $existing = Exchange::query()->where(['connection_id' => $connection->id, 'direction' => 'inbound', 'idempotency_key' => $key])->first();
            if ($existing !== null) {
                abort_unless(hash_equals($existing->payload_digest, $digest), 409, 'This key was already used for another bundle.');

                return [$existing, false];
            }

            $id = $request->attributes->get('request_id');

            return [Exchange::query()->create([
                'connection_id' => $connection->id,
                'direction' => 'inbound',
                'idempotency_key' => $key,
                'payload_digest' => $digest,
                'payload' => $bundle,
                'status' => ExchangeStatus::Received,
                'correlation_id' => is_string($id) && Str::isUuid($id) ? $id : (string) Str::uuid(),
                'received_at' => now(),
            ]), true];
        });
    }

    /** One attempt. Returns whether the bundle was imported. */
    public function process(Request $request, IntegrationConnection $connection, Exchange $exchange): bool
    {
        try {
            return DB::transaction(function () use ($request, $connection, $exchange): bool {
                Exchange::query()->whereKey($exchange->id)->lockForUpdate()->sole();
                $exchange->refresh();
                if (! $exchange->isRetryable()) {
                    return $exchange->status === ExchangeStatus::Completed;
                }
                $outcomes = $this->importer->import($connection, $exchange);
                $this->finish($exchange, ExchangeStatus::Completed, null, $outcomes);
                $this->audit->record($request, 'exchange.import', 'exchange', $exchange->id, workspaceId: $connection->workspace_id);

                return true;
            });
        } catch (FhirException $refused) {
            $this->refuse($request, $connection, $exchange, ExchangeStatus::Rejected, $refused);
        } catch (Throwable $error) {
            report($error);
            $this->refuse($request, $connection, $exchange, ExchangeStatus::Failed, new FhirException(ExchangeErrorCode::Internal));
        }

        return false;
    }

    /** The import was undone. This keeps only the reason. */
    private function refuse(Request $request, IntegrationConnection $connection, Exchange $exchange, ExchangeStatus $status, FhirException $reason): void
    {
        DB::transaction(function () use ($request, $connection, $exchange, $status, $reason): void {
            $exchange->refresh();
            $this->finish($exchange, $status, $reason->error, [
                ['resource_type' => $reason->resourceType, 'external_id' => $reason->externalId, 'status' => 'rejected', 'error_code' => $reason->error, 'record_id' => null],
            ]);
            $this->audit->record($request, 'exchange.import', 'exchange', $exchange->id, outcome: 'failure', workspaceId: $connection->workspace_id);
        });
    }

    /**
     * @param  list<array<string, mixed>>  $outcomes
     */
    private function finish(Exchange $exchange, ExchangeStatus $status, ?ExchangeErrorCode $error, array $outcomes): void
    {
        $exchange->fill(['status' => $status, 'error_code' => $error, 'attempts' => $exchange->attempts + 1, 'completed_at' => now()]);
        if ($error === null || ! $error->retryable()) {
            $exchange->payload = null;
        }
        $exchange->save();
        foreach ($outcomes as $outcome) {
            $exchange->outcomes()->create([...$outcome, 'attempt' => $exchange->attempts]);
        }
    }
}
