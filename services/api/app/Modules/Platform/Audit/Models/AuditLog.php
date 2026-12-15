<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Models;

use App\Modules\Platform\Audit\Exceptions\AuditIntegrityException;

/**
 * Read-only view of the audit history. Only AuditService adds events.
 */
class AuditLog extends AuditEvent
{
    protected $table = 'audit_events';

    protected static function booted(): void
    {
        $refuse = static function (): never {
            throw new AuditIntegrityException('Audit history is append only.');
        };
        static::saving($refuse);
        static::deleting($refuse);
    }
}
