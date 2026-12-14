<?php

declare(strict_types=1);

namespace App\Modules\Platform\Verification\Events;

final readonly class VerificationDecided
{
    public function __construct(
        public string $verificationRequestId,
        public string $decision,
        public ?string $professionalCredentialId,
        public ?string $organizationId,
    ) {}
}
