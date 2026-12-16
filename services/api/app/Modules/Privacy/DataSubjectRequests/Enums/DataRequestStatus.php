<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Enums;

enum DataRequestStatus: string
{
    case Received = 'received';
    case InReview = 'in_review';
    case Completed = 'completed';
    case Refused = 'refused';
}
