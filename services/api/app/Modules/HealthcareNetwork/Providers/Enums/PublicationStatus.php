<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Providers\Enums;

enum PublicationStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Suspended = 'suspended';
}
