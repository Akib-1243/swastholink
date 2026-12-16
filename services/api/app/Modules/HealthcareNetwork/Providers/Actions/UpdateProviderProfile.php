<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Providers\Actions;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\ProviderWorkspaceQuery;
use App\Modules\HealthcareNetwork\Providers\Enums\PublicationStatus;
use App\Modules\HealthcareNetwork\Providers\Models\ProviderProfile;
use App\Modules\HealthcareNetwork\Providers\Policies\ProviderProfilePolicy;
use App\Modules\HealthcareNetwork\Providers\Requests\UpdateProviderProfileRequest;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;

/** Call inside a transaction. */
final class UpdateProviderProfile
{
    public function __construct(
        private ProviderProfilePolicy $policy,
        private ProviderWorkspaceQuery $workspaces,
        private AuditService $audit,
    ) {}

    public function handle(UpdateProviderProfileRequest $request, ProviderProfile $profile): void
    {
        /** @var User $actor */
        $actor = $request->user();
        $changes = $request->text();
        abort_unless($changes === [] || $this->policy->manage($actor, $profile->workspace_id), 403);

        $status = PublicationStatus::tryFrom((string) $request->validated('publicationStatus'));
        if ($status !== null && $status !== $profile->publication_status) {
            $this->checkStatus($actor, $profile, $status);
            $changes['publication_status'] = $status;
        }
        abort_unless($changes !== [] || $this->policy->manage($actor, $profile->workspace_id) || $this->policy->suspend($actor), 403);

        $profile->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'provider_profile.update', 'provider_profile', $profile->id, workspaceId: $profile->workspace_id);
    }

    private function checkStatus(User $actor, ProviderProfile $profile, PublicationStatus $status): void
    {
        if ($status === PublicationStatus::Suspended || $profile->publication_status === PublicationStatus::Suspended) {
            abort_unless($this->policy->suspend($actor), 403, 'Only a platform administrator can suspend or restore a profile.');
            abort_if($status === PublicationStatus::Published, 409, 'A restored profile becomes a draft first.');

            return;
        }
        abort_unless($this->policy->manage($actor, $profile->workspace_id), 403);
        abort_if($status === PublicationStatus::Published && ! $this->workspaces->reviewed()->whereKey($profile->workspace_id)->exists(), 409,
            'Only a reviewed provider can publish a profile.');
    }
}
