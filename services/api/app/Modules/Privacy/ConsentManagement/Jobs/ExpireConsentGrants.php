<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Jobs;

use App\Modules\Privacy\ConsentManagement\Enums\ConsentStatus;
use App\Modules\Privacy\ConsentManagement\Events\ConsentExpired;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\SharedServices\Notifications\Models\OutboxEvent;
use App\Modules\SharedServices\Notifications\Services\OutboxService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

/**
 * Announces each consent whose end date has passed with one `consent.expired` outbox event.
 *
 * Access already stops on the next request: Consent::unexpired() ignores a lapsed consent and currentStatus()
 * reads it as expired without waiting for this job. The job only tells webhook subscribers, once per consent, and
 * never changes the consent row. Run daily by `platform:maintain`.
 */
final class ExpireConsentGrants implements ShouldQueue
{
    use Queueable;

    public function handle(OutboxService $outbox): int
    {
        $recorded = 0;

        Consent::query()
            ->where('consent_grants.status', ConsentStatus::Active)
            ->where('consent_grants.valid_until', '<=', now())
            ->whereNotExists(function ($query): void {
                $query->selectRaw('1')->from('outbox_events')
                    ->whereColumn('outbox_events.subject_id', 'consent_grants.id')
                    ->where('outbox_events.subject_type', 'consent')
                    ->where('outbox_events.event_type', 'consent.expired');
            })
            ->chunkById(200, function ($consents) use ($outbox, &$recorded): void {
                foreach ($consents as $consent) {
                    $sent = DB::transaction(function () use ($consent, $outbox): bool {
                        $locked = Consent::query()->whereKey($consent->getKey())->lockForUpdate()->first();

                        if ($locked === null || $locked->status !== ConsentStatus::Active || $locked->valid_until->isFuture()) {
                            return false;
                        }

                        $already = OutboxEvent::query()
                            ->where('event_type', 'consent.expired')
                            ->where('subject_type', 'consent')
                            ->where('subject_id', $locked->id)
                            ->exists();

                        if ($already) {
                            return false;
                        }

                        $outbox->record('consent.expired', 'consent', (string) $locked->id, [
                            'consentId' => (string) $locked->id,
                            'patientId' => (string) $locked->patient_id,
                        ], workspaceId: $locked->recipient_workspace_id);
                        Event::dispatch(new ConsentExpired($locked));

                        return true;
                    });

                    if ($sent) {
                        $recorded++;
                    }
                }
            });

        return $recorded;
    }
}
