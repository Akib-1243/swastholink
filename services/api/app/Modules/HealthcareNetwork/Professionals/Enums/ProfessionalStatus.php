<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Enums;

/** Publication of a professional profile. Review decisions move it; the professional cannot. */
enum ProfessionalStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Suspended = 'suspended';
}
