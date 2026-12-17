<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Consultations\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\CareReferences;
use App\Modules\CareDelivery\Consultations\Enums\ConsultationStatus;
use App\Modules\CareDelivery\Consultations\Models\Consultation;
use App\Modules\CareDelivery\Consultations\Policies\ConsultationPolicy;
use App\Modules\CareDelivery\Consultations\Requests\StoreConsultationRequest;
use App\Modules\Clinical\Encounters\Enums\EncounterStatus;
use App\Modules\Clinical\Encounters\Models\Encounter;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use Illuminate\Support\Facades\DB;

/** Call inside a transaction. */
final class StartConsultation
{
    public function __construct(private ConsentEvaluationService $consents, private ConsultationPolicy $policy, private CareReferences $references) {}

    public function handle(StoreConsultationRequest $request, User $user): Consultation
    {
        $encounter = Encounter::query()->whereIn('record_id', $this->consents->readable($user)->select('patient_records.id'))->findOrFail($request->validated('encounterId'));
        $record = PatientRecord::query()->whereKey($encounter->record_id)->lockForUpdate()->sole();
        abort_unless($this->policy->write($user, $record), 403, 'You cannot start a consultation for this visit record.');
        abort_if($record->status === ClinicalRecordStatus::EnteredInError, 409, 'This visit record was entered in error.');
        $encounter->refresh();
        abort_unless($encounter->status() === EncounterStatus::InProgress, 409, 'This visit record is already completed.');
        abort_if(Consultation::query()->where('encounter_id', $encounter->id)->exists(), 409, 'This visit record already has a consultation.');
        $appointmentId = $request->validated('appointmentId');
        if ($appointmentId !== null) {
            $this->references->appointment($appointmentId, $record->patient_id, $record->workspace_id);
            DB::table('appointments')->where('id', $appointmentId)->lockForUpdate()->first();
            abort_if(Consultation::query()->where('appointment_id', $appointmentId)->where('status', '!=', ConsultationStatus::Cancelled)->exists(), 409, 'This appointment already has a consultation.');
        }

        return Consultation::query()->create(['encounter_id' => $encounter->id, 'appointment_id' => $appointmentId, 'modality' => $request->validated('modality')]);
    }
}
