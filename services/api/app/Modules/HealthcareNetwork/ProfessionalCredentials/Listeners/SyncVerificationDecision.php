<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Listeners;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\Platform\Verification\Events\VerificationDecided;

final class SyncVerificationDecision
{
    public function handle(VerificationDecided $event): void
    {
        if ($event->professionalCredentialId !== null) {
            $credential = ProfessionalCredential::query()->with('professional')->find($event->professionalCredentialId);
            if ($credential instanceof ProfessionalCredential) {
                if ($event->decision === 'approved') {
                    $credential->update(['status' => 'verified']);
                    $credential->professional?->update(['publication_status' => 'published']);
                } else {
                    $credential->update(['status' => 'rejected']);
                }
            }

            return;
        }

        if ($event->organizationId !== null && $event->decision === 'approved') {
            HealthcareOrganization::query()
                ->where('organization_id', $event->organizationId)
                ->update(['publication_status' => 'published']);
        }
    }
}
