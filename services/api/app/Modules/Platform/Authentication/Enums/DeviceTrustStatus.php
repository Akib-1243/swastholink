<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Enums;

enum DeviceTrustStatus: string
{
    case Trusted = 'trusted';
    case Untrusted = 'untrusted';
    case Revoked = 'revoked';

    public function isTrusted(): bool
    {
        return $this === self::Trusted;
    }
}
