<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalScopes\Enums;

/** Work that needs an approved scope on top of a verified licence. */
enum ScopeCode: string
{
    case Prescribing = 'prescribing';
    case Reporting = 'reporting';
    case Operating = 'operating';
}
