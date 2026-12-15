<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Actions;

use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Services\OrganizationMembershipService;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Support\Str;

/**
 * Create a draft profile with the practice workspace its owner works in.
 *
 * Call inside a transaction: a failure must not leave a profile without a workspace.
 */
final class CreateProfessionalProfile
{
    public function __construct(private OrganizationMembershipService $memberships) {}

    /**
     * @param  list<string>  $specialtyIds
     * @return array{professional: Professional, workspace: Workspace}
     */
    public function handle(User $user, string $publicName, string $professionCode, array $specialtyIds = []): array
    {
        abort_if($user->professional()->exists(), 409, 'Professional participation already exists for this account.');

        $publicName = trim($publicName);
        $professional = Professional::query()->create([
            'user_id' => $user->id,
            'public_name' => $publicName,
            'profession_code' => $professionCode,
            // Names repeat, so the public address always carries a random ending.
            'slug' => trim(Str::slug($publicName).'-'.Str::lower(Str::random(8)), '-'),
        ]);
        $professional->specialties()->sync($specialtyIds);

        $workspace = Workspace::query()->create([
            'owner_user_id' => $user->id,
            'name' => mb_substr($publicName.' Practice', 0, 150),
            'status' => 'active',
        ]);
        $this->memberships->bootstrap($workspace, $user);

        return ['professional' => $professional, 'workspace' => $workspace];
    }
}
