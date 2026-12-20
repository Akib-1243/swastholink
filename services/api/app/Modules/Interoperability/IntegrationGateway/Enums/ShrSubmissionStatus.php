<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Enums;

enum ShrSubmissionStatus: string
{
    /** Recorded, not sent yet. */
    case Pending = 'pending';
    /** The SHR endpoint accepted the bundle. */
    case Sent = 'sent';
    /** The endpoint refused it, or could not be reached. */
    case Failed = 'failed';
}
