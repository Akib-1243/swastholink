<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Enums;

enum DataRequestType: string
{
    case Access = 'access';
    case Correction = 'correction';
    case Portability = 'portability';
    /** Deletes nothing by itself; a person decides. */
    case Erasure = 'erasure';
}
