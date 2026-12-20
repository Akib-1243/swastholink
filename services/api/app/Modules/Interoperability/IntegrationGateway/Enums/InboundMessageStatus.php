<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Enums;

enum InboundMessageStatus: string
{
    /** Kept, not imported yet. */
    case Received = 'received';
    /** Imported completely, or was here already. */
    case Processed = 'processed';
    /** Not imported: refused, failed, or held for a replay. */
    case Failed = 'failed';
}
