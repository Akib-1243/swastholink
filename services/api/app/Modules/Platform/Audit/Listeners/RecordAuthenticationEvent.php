<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Listeners;

use App\Modules\Platform\Audit\Actions\RecordAuditEvent;
use App\Modules\Platform\Audit\DTOs\AuditEventData;
use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Authentication\Events\SuspiciousLoginDetected;

/** Ordinary sign-ins are recorded by AuthController; this adds the suspicious ones. */
final class RecordAuthenticationEvent
{
    public function __construct(private RecordAuditEvent $record) {}

    public function handle(SuspiciousLoginDetected $event): void
    {
        // After failed attempts nobody has proved who they are, so there is no actor.
        $signedIn = $event->reasonCode === 'revoked_device';
        $this->record->handle(new AuditEventData(AuditAction::AuthLoginSuspicious, 'user', (string) $event->user->id,
            $signedIn ? 'success' : 'denied', $signedIn ? $event->user->id : null, reasonCode: $event->reasonCode));
    }
}
