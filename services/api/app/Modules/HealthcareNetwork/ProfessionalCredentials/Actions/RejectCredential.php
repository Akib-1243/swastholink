<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Actions;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Enums\CredentialStatus;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\HealthcareNetwork\Professionals\Actions\UpdateProfessionalStatus;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;

/** Applies a reviewer's rejection. */
final class RejectCredential
{
    public function __construct(private UpdateProfessionalStatus $status) {}

    public function handle(ProfessionalCredential $credential): void
    {
        $credential->update(['status' => CredentialStatus::Rejected->value]);
        $this->status->handle(Professional::query()->whereKey($credential->professional_id)->sole());
    }
}
