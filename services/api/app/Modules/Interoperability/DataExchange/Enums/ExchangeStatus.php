<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataExchange\Enums;

enum ExchangeStatus: string
{
    /** Safely stored, but not worked on yet. */
    case Received = 'received';
    /** Everything in the bundle was imported, or was here already. */
    case Completed = 'completed';
    /** Nothing was imported: the bundle or the permission was not right. */
    case Rejected = 'rejected';
    /** Nothing was imported: something went wrong on our side. */
    case Failed = 'failed';
}
