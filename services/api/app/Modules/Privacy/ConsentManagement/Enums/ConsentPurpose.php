<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Enums;

enum ConsentPurpose: string
{
    case Treatment = 'treatment';
    case CareReview = 'care_review';
    case SecondOpinion = 'second_opinion';
}
