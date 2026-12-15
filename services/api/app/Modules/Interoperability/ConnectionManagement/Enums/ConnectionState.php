<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ConnectionManagement\Enums;

enum ConnectionState: string
{
    /** Created, with no credential yet. */
    case Pending = 'pending';
    case Active = 'active';
    case Revoked = 'revoked';
}
