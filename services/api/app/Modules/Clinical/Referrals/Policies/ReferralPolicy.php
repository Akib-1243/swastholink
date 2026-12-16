<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Referrals\Policies;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\Referrals\Models\Referral;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;

final class ReferralPolicy
{
    public function __construct(private ProviderAccess $providers, private ConsentEvaluationService $consents) {}

    /** The named professional, or anyone with a provider role in the named workspace. */
    public function answer(User $user, Referral $referral): bool
    {
        return in_array($referral->recipient_workspace_id, $this->providers->workspaceIds($user), true)
            || ($referral->recipient_professional_id !== null && $this->providers->professional($user)?->id === $referral->recipient_professional_id);
    }

    /** The workspace that sent it, while the patient still allows this. */
    public function send(User $user, PatientRecord $record): bool
    {
        return $this->consents->mayWrite($user, $record->patient_id, $record->workspace_id, $record->record_kind, $record->id);
    }
}
