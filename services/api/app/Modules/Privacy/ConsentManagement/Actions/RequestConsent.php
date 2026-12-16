<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Actions;

use App\Modules\HealthcareNetwork\PatientConnections\Queries\ProfessionalConnectionQuery;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentStatus;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\Privacy\ConsentManagement\Requests\GrantConsentRequest;
use App\Modules\Privacy\ConsentManagement\Services\ConsentHistoryService;
use App\Modules\Privacy\ConsentManagement\Services\ConsentService;
use App\Modules\SharedServices\Notifications\Enums\NotificationTemplate;
use App\Modules\SharedServices\Notifications\Services\NotificationService;

/** A connected provider asks. Nothing is shared until the patient agrees. Call inside a transaction. */
final class RequestConsent
{
    public function __construct(
        private ConsentService $consents,
        private ProfessionalConnectionQuery $connections,
        private ConsentHistoryService $history,
        private NotificationService $notifications,
    ) {}

    public function handle(GrantConsentRequest $request): Consent
    {
        $professionalId = $request->validated('recipientProfessionalId');
        $workspaceId = $request->validated('recipientWorkspaceId');
        $patient = $this->consents->lockPatient((string) $request->validated('patientId'));

        // The same answer for an unknown patient, so an id cannot be tested here.
        abort_unless($patient !== null && $this->connections->forProvider($request->actor())
            ->where('patient_id', $patient->id)->where('status', 'accepted')
            ->where('professional_id', $professionalId)->where('workspace_id', $workspaceId)->exists(),
            403, 'You can ask only patients who are connected to you.');

        $recipient = $this->consents->recipient($patient, $professionalId, $workspaceId);
        abort_if(Consent::query()->where('patient_id', $patient->id)->where($recipient)->where('status', ConsentStatus::Requested)->exists(),
            409, 'This patient has not answered your last request yet.');

        $consent = Consent::query()->create([
            ...$request->terms(), ...$recipient,
            'patient_id' => $patient->id,
            'requested_by' => $request->actor()->id,
            'status' => ConsentStatus::Requested,
        ]);
        $consent->scopes()->createMany($request->scopes());
        $this->history->record($consent, $request->actor(), ConsentStatus::Requested);
        $this->notifications->toPatient($patient->id, NotificationTemplate::ConsentRequested, 'consent', $consent->id);

        return $consent;
    }
}
