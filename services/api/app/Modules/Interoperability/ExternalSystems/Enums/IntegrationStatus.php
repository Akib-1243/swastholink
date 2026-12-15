<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalSystems\Enums;

enum IntegrationStatus: string
{
    case Active = 'active';
    /** Final. The imported records still name the system. */
    case Disabled = 'disabled';
}
