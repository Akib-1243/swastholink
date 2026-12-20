<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentStatus;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\Privacy\ConsentManagement\Policies\ConsentPolicy;
use App\Modules\Privacy\ConsentManagement\Services\ConsentHistoryService;
use App\Modules\SharedServices\Notifications\Services\OutboxService;

/** Final, and effective on the next request. Giving access again needs a new consent. */
final class RevokeConsent
{
    public function __construct(private ConsentPolicy $policy, private ConsentHistoryService $history, private OutboxService $outbox) {}

    public function handle(User $actor, Consent $consent): void
    {
        abort_unless($this->policy->decide($actor, $consent->patient), 403);
        $consent->changeFrom(ConsentStatus::Active, ['status' => ConsentStatus::Revoked, 'revoked_at' => now()]);
        $this->history->record($consent, $actor, ConsentStatus::Revoked);
        $this->outbox->record('consent.revoked', 'consent', $consent->id, ['consentId' => $consent->id, 'patientId' => $consent->patient_id], workspaceId: $consent->recipient_workspace_id);
    }
}
