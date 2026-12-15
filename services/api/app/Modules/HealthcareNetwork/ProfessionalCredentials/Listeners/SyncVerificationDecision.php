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
                    $professional = $credential->professional;
                    if ($professional?->publication_status === 'published'
                        && ! $professional->credentials()->where('status', 'verified')->exists()) {
                        $professional->update(['publication_status' => 'draft']);
                    }
                }
            }

            return;
        }

        if ($event->organizationId !== null) {
            $organization = HealthcareOrganization::query()->where('organization_id', $event->organizationId);
            if ($event->decision === 'approved') {
                $organization->update(['publication_status' => 'published']);
            } else {
                $organization->where('publication_status', 'published')->update(['publication_status' => 'draft']);
            }
        }
    }
}
