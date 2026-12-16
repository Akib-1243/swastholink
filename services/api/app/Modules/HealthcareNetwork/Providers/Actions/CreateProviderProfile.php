<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Providers\Actions;

use App\Modules\HealthcareNetwork\Providers\Models\ProviderProfile;
use App\Modules\HealthcareNetwork\Providers\Requests\StoreProviderProfileRequest;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Support\Str;

/** Starts as a draft. Call inside a transaction. */
final class CreateProviderProfile
{
    public function __construct(private AuditService $audit) {}

    public function handle(StoreProviderProfileRequest $request): ProviderProfile
    {
        $workspaceId = (string) $request->validated('workspaceId');
        // Locking the workspace makes a repeated request see the first one.
        Workspace::query()->whereKey($workspaceId)->lockForUpdate()->firstOrFail();
        abort_if(ProviderProfile::query()->where('workspace_id', $workspaceId)->exists(), 409, 'This workspace already has a public profile.');

        $name = trim((string) $request->validated('publicName'));
        $profile = ProviderProfile::query()->create([
            'workspace_id' => $workspaceId,
            'public_name' => $name,
            'slug' => $this->slug($name),
            'summary' => $request->validated('summary'),
        ]);
        $this->audit->record($request, 'provider_profile.create', 'provider_profile', $profile->id, workspaceId: $workspaceId);

        return $profile;
    }

    /** Stays the same when the name changes, so links keep working. */
    private function slug(string $name): string
    {
        $slug = Str::slug($name);

        return $slug === '' || ProviderProfile::query()->where('slug', $slug)->exists()
            ? trim($slug.'-'.Str::lower(Str::random(8)), '-') : $slug;
    }
}
