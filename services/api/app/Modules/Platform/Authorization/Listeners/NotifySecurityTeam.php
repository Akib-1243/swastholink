<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Listeners;

use App\Modules\Platform\Audit\Events\AuditIntegrityViolationDetected;
use App\Modules\Platform\Authorization\Events\BreakGlassAccessGranted;
use App\Modules\Platform\Authorization\Events\RoleAssigned;
use App\Modules\Platform\Authorization\Events\RoleRevoked;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Identity\Notifications\SecurityAlertNotification;
use Illuminate\Support\Facades\Log;

/** Alerts the administrators who can manage roles. */
final class NotifySecurityTeam
{
    public function handle(RoleAssigned|RoleRevoked|BreakGlassAccessGranted|AuditIntegrityViolationDetected $event): void
    {
        $message = match (true) {
            $event instanceof BreakGlassAccessGranted => 'Emergency access was opened. Review it in the audit history.',
            $event instanceof AuditIntegrityViolationDetected => 'Audit history no longer matches its checkpoints for: '.implode(', ', $event->days).'.',
            // Workspace roles are the workspace owner's business.
            $event->workspaceId !== null => null,
            $event instanceof RoleAssigned => "The platform role \"{$event->role->name}\" was given to account {$event->user->id}.",
            default => "The platform role \"{$event->role->name}\" was taken from account {$event->user->id}.",
        };
        if ($message === null) {
            return;
        }
        if ($event instanceof AuditIntegrityViolationDetected) {
            Log::critical('audit.integrity_violation', ['days' => $event->days]);
        }
        $team = User::query()->where('status', 'active')->whereNotNull('email_verified_at')
            ->whereHas('roles.capabilities', fn ($q) => $q->where('code', 'role.manage'))->get()->all();
        (new SecurityAlertNotification('SwasthoLink security alert', $message))->deliverTo(...$team);
    }
}
