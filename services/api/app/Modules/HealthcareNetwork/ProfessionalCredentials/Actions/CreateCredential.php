<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Actions;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\Platform\Identity\Models\User;

/** Adds a draft credential to the user's own profile. Nothing is reviewed until it is submitted. */
final class CreateCredential
{
    /**
     * @param  array{issuer: string, credentialType: string, identifier: string, expiresOn?: string|null}  $data
     */
    public function handle(User $user, array $data): ProfessionalCredential
    {
        $professional = $user->professional()->lockForUpdate()->firstOrFail();
        $details = [
            'issuer' => $data['issuer'],
            'credential_type' => $data['credentialType'],
            'identifier' => $data['identifier'],
        ];
        // A rejected or revoked one stays as history and may be entered again.
        abort_if($professional->credentials()->where($details)->whereNotIn('status', ['rejected', 'revoked'])->exists(), 409,
            'This credential is already on your profile.');

        return $professional->credentials()->create([...$details, 'expires_on' => $data['expiresOn'] ?? null]);
    }
}
