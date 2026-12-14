<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Services;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\Platform\Authorization\Contracts\CredentialStatusReader;

final class CredentialStatusService implements CredentialStatusReader
{
    public function hasVerifiedProfessionalCredential(int $userId): bool
    {
        return ProfessionalCredential::query()
            ->where('status', 'verified')
            ->whereHas('professional', fn ($q) => $q->where('user_id', $userId))
            ->exists();
    }
}
