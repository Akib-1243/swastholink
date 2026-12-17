<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Enums;

/**
 * What a person asks the platform to do with their data.
 *
 * The registry says `request_type (text)`. Free text would let a caller name
 * a request the platform never handles, so the types are fixed here.
 */
enum DataSubjectRequestType: string
{
    /** Give the person a copy of their data. */
    case Access = 'access';

    /** Correct something that is wrong. */
    case Correction = 'correction';

    /** Remove the person's data. */
    case Deletion = 'deletion';

    /** Keep the data but stop using it. */
    case Restriction = 'restriction';

    /** Give the person their data in a portable form. */
    case Portability = 'portability';
}
