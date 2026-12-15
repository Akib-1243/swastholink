<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Actions;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Enums\CredentialStatus;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\HealthcareNetwork\Professionals\Actions\UpdateProfessionalStatus;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use Illuminate\Support\Str;

/** Applies a reviewer's approval. */
final class VerifyCredential
{
    public function __construct(private UpdateProfessionalStatus $status) {}

    public function handle(ProfessionalCredential $credential): void
    {
        abort_if($credential->isExpired(), 409, 'This credential has expired and cannot be approved.');
        // The unique index is the final guard; this gives the reviewer a clear answer.
        abort_if(ProfessionalCredential::query()->whereKeyNot($credential->id)
            ->where('status', CredentialStatus::Verified->value)
            ->where('credential_type', $credential->credential_type)
            ->whereRaw('lower(issuer) = ?', [Str::lower($credential->issuer)])
            ->whereRaw('lower(identifier) = ?', [Str::lower($credential->identifier)])
            ->exists(), 409, 'This credential is already verified. Reject the request as a duplicate.');

        $credential->update(['status' => CredentialStatus::Verified->value]);
        $this->status->handle(Professional::query()->whereKey($credential->professional_id)->sole());
    }
}
