<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Enums;

/**
 * Where a request stands.
 *
 * A request is opened by the person and closed by the platform. The person
 * never moves it themselves.
 */
enum DataSubjectRequestStatus: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Rejected = 'rejected';
}
