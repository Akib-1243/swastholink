<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalCredentials\Actions;

use App\Modules\HealthcareNetwork\ProfessionalCredentials\Enums\CredentialStatus;
use App\Modules\HealthcareNetwork\ProfessionalCredentials\Models\ProfessionalCredential;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Verification\Services\VerificationService;
use Illuminate\Http\Request;

/** Sends one credential to the reviewers. Only one request per professional can wait at a time. */
final class SubmitCredential
{
    public function __construct(private VerificationService $verifications, private AuditService $audit) {}

    public function handle(Request $request, User $user, ProfessionalCredential $credential): void
    {
        abort_unless(CredentialStatus::from($credential->status)->canBeSubmitted(), 409, 'This credential has already been submitted.');
        abort_if($credential->isExpired(), 409, 'This credential has expired. Add the renewed one instead.');

        $review = $this->verifications->submitCredential($user, $credential->id);
        $this->audit->record($request, 'verification.submit', 'verification_request', $review->id);
        $credential->refresh();
    }
}
