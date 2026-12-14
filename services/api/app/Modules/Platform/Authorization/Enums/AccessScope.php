<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Enums;

enum AccessScope: string
{
    case Platform = 'platform';
    case Workspace = 'workspace';
    case Organization = 'organization';

    public function allowsWiderThan(self $other): bool
    {
        return match ($this) {
            self::Platform => true,
            self::Organization => $other === self::Workspace,
            self::Workspace => false,
        };
    }
}
