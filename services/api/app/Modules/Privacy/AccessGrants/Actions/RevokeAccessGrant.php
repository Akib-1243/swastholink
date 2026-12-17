<?php

declare(strict_types=1);

namespace App\Modules\Privacy\AccessGrants\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Actions\RevokeConsent;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use Illuminate\Http\Request;

/** ConsentManagement makes the change, so there is one set of consent rules. Call inside a transaction. */
final class RevokeAccessGrant
{
    public function __construct(private RevokeConsent $revoke, private AuditService $audit) {}

    public function handle(Request $request, User $actor, Consent $consent): void
    {
        $this->revoke->handle($actor, $consent);
        $this->audit->record($request, 'consent.revoke', 'consent', $consent->id, workspaceId: $consent->recipient_workspace_id);
    }
}
