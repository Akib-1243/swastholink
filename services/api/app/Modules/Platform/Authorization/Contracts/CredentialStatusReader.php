<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Contracts;

interface CredentialStatusReader
{
    public function hasVerifiedProfessionalCredential(string $userId): bool;
}
