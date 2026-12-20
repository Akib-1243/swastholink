<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Encounters\Actions;

use App\Modules\Clinical\Encounters\Events\EncounterCompleted;
use App\Modules\Clinical\Encounters\Models\Encounter;
use App\Modules\Clinical\Encounters\Requests\CompleteEncounterRequest;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use App\Modules\SharedServices\Notifications\Services\OutboxService;
use App\Shared\Http\Timestamp;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\ValidationException;

/** Ending a visit is its normal next step, not a correction. Call inside a transaction. */
final class CompleteEncounter
{
    public function __construct(
        private ConsentEvaluationService $consents,
        private OutboxService $outbox,
    ) {}

    public function handle(CompleteEncounterRequest $request, ClinicalEntry $encounter): void
    {
        /** @var Encounter $encounter */
        /** @var User $actor */
        $actor = $request->user();
        $record = PatientRecord::query()->whereKey($encounter->record_id)->lockForUpdate()->sole();
        $encounter->refresh();
        abort_unless($this->consents->mayWrite($actor, $record->patient_id, $record->workspace_id, $record->record_kind, $record->id), 403, 'The patient has not allowed this.');
        abort_if($encounter->ended_at !== null || $record->status === ClinicalRecordStatus::EnteredInError, 409, 'This encounter is already closed.');

        $endedAt = Timestamp::from($request, 'endedAt') ?? now();
        if ($endedAt->lt($record->event_at)) {
            throw ValidationException::withMessages(['endedAt' => ['An encounter cannot end before it starts.']]);
        }
        $record->changeAtVersion($request->integer('version'), []);
        $encounter->update(['ended_at' => $endedAt]);
        $this->outbox->record('encounter.completed', 'encounter', (string) $encounter->id, [
            'encounterId' => (string) $encounter->id,
            'patientId' => (string) $record->patient_id,
        ], workspaceId: $record->workspace_id);
        Event::dispatch(new EncounterCompleted($encounter));
    }
}
