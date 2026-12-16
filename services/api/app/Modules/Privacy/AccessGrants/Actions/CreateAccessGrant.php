<?php

declare(strict_types=1);

namespace App\Modules\Privacy\AccessGrants\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Privacy\AccessGrants\Requests\StoreAccessGrantRequest;
use App\Modules\Privacy\ConsentManagement\Actions\GrantConsent;
use App\Modules\Privacy\ConsentManagement\Models\Consent;

/** ConsentManagement makes the change, so there is one set of consent rules. Call inside a transaction. */
final class CreateAccessGrant
{
    public function __construct(private GrantConsent $grant, private AuditService $audit) {}

    public function handle(StoreAccessGrantRequest $request): Consent
    {
        $consent = $this->grant->handle($request);
        $this->audit->record($request, 'consent.grant', 'consent', $consent->id, workspaceId: $consent->recipient_workspace_id);

        return $consent;
    }
}
