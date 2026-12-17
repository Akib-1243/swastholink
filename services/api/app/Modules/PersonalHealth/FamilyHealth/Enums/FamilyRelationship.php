<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\FamilyHealth\Enums;

enum FamilyRelationship: string
{
    case Spouse = 'spouse';
    case Parent = 'parent';
    case Child = 'child';
    case Sibling = 'sibling';
    case Guardian = 'guardian';
    case Caregiver = 'caregiver';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Spouse => 'Spouse',
            self::Parent => 'Parent',
            self::Child => 'Child',
            self::Sibling => 'Sibling',
            self::Guardian => 'Guardian',
            self::Caregiver => 'Caregiver',
            self::Other => 'Other',
        };
    }
}
