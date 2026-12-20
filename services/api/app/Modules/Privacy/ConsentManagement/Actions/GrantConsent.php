<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Actions;

use App\Modules\Privacy\ConsentManagement\Enums\ConsentStatus;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\Privacy\ConsentManagement\Requests\GrantConsentRequest;
use App\Modules\Privacy\ConsentManagement\Services\ConsentHistoryService;
use App\Modules\Privacy\ConsentManagement\Services\ConsentService;
use App\Modules\SharedServices\Notifications\Enums\NotificationTemplate;
use App\Modules\SharedServices\Notifications\Services\NotificationService;
use App\Modules\SharedServices\Notifications\Services\OutboxService;
use Illuminate\Validation\ValidationException;

/**
 * The patient gives consent, on their own or in answer to a request.
 *
 * What the patient sends is what counts, so they may agree to less than was asked.
 * Call inside a transaction.
 */
final class GrantConsent
{
    public function __construct(
        private ConsentService $consents,
        private ConsentHistoryService $history,
        private NotificationService $notifications,
        private OutboxService $outbox,
    ) {}

    public function handle(GrantConsentRequest $request): Consent
    {
        $actor = $request->actor();
        $patient = $this->consents->lockPatient((string) $request->validated('patientId'));
        abort_if($patient === null, 403);
        $recipient = $this->consents->recipient($patient, $request->validated('recipientProfessionalId'), $request->validated('recipientWorkspaceId'));
        $terms = $request->terms();

        // Two live consents for one purpose would let access continue after the patient revokes one.
        abort_if(Consent::query()->unexpired()->where('patient_id', $patient->id)->where($recipient)->where('purpose', $terms['purpose'])->exists(),
            409, 'You already share records with this provider for this purpose. Revoke that consent first.');

        $granted = [...$terms, 'grantor_user_id' => $actor->id, 'status' => ConsentStatus::Active];
        $requestId = $request->validated('requestId');
        if ($requestId === null) {
            $consent = Consent::query()->create([...$granted, ...$recipient, 'patient_id' => $patient->id, 'requested_by' => $actor->id]);
        } else {
            $consent = Consent::query()->where('patient_id', $patient->id)->where($recipient)->find($requestId)
                ?? throw ValidationException::withMessages(['requestId' => ['This request does not exist for this provider.']]);
            $consent->changeFrom(ConsentStatus::Requested, $granted);
            $consent->scopes()->delete();
        }
        $consent->scopes()->createMany($request->scopes());
        $this->history->record($consent, $actor, ConsentStatus::Active);
        $this->outbox->record('consent.granted', 'consent', $consent->id, ['consentId' => $consent->id, 'patientId' => $patient->id], workspaceId: $consent->recipient_workspace_id);
        if ($requestId !== null) {
            $this->notifications->toUser($consent->requested_by, NotificationTemplate::ConsentGranted, 'consent', $consent->id);
        }

        return $consent;
    }
}
