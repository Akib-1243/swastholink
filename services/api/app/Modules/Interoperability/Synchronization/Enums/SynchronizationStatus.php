<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\Synchronization\Enums;

enum SynchronizationStatus: string
{
    case Running = 'running';
    case Completed = 'completed';
    case Failed = 'failed';
}
