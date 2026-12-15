<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Listeners;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Actions\RejectCredential;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Actions\VerifyCredential;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\Platform\Verification\Events\VerificationDecided;

final class SyncVerificationDecision
{
    public function __construct(private VerifyCredential $verify, private RejectCredential $reject) {}

    public function handle(VerificationDecided $event): void
    {
        if ($event->professionalCredentialId !== null) {
            $credential = ProfessionalCredential::query()->find($event->professionalCredentialId);
            if ($credential instanceof ProfessionalCredential) {
                $event->decision === 'approved' ? $this->verify->handle($credential) : $this->reject->handle($credential);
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
