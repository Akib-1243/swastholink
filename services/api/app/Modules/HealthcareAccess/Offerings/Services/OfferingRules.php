<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Offerings\Services;

use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Clinical\FacilityScope;
use Illuminate\Support\Facades\DB;

/**
 * What creating and changing an offering share: who may do it, and that the
 * facility and professional named belong to the offering's workspace.
 */
final class OfferingRules
{
    private const array FIELDS = [
        'facilityId' => 'facility_id',
        'professionalId' => 'professional_id',
        'priceMinor' => 'price_minor',
        'currency' => 'currency',
        'description' => 'description',
        'durationMinutes' => 'duration_minutes',
        'delivery' => 'delivery',
    ];

    public function __construct(
        private CapabilityResolver $capabilities,
        private FacilityScope $facilities,
        private ProviderAccess $providers,
    ) {}

    public function assertManages(User $actor, string $workspaceId): void
    {
        abort_unless($this->capabilities->hasWorkspaceCapability($actor, $workspaceId, 'workspace.manage'), 403, 'You may not manage the offerings of this workspace.');
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function columns(array $input): array
    {
        $columns = [];
        foreach (self::FIELDS as $field => $column) {
            if (array_key_exists($field, $input)) {
                $columns[$column] = $input[$field];
            }
        }

        return $columns;
    }

    /**
     * @param  array<string, mixed>  $columns
     */
    public function assertPlace(array $columns, string $workspaceId): void
    {
        if (($columns['facility_id'] ?? null) !== null) {
            abort_unless($this->facilities->workspaceIdOf($columns['facility_id']) === $workspaceId, 422, 'The facility is not part of this workspace.');
        }
        if (($columns['professional_id'] ?? null) !== null) {
            $userId = DB::table('professionals')->where('id', $columns['professional_id'])->value('user_id');
            $user = is_string($userId) ? User::query()->find($userId) : null;
            abort_unless($user !== null && in_array($workspaceId, $this->providers->workspaceIds($user), true), 422, 'The professional does not work in this workspace.');
        }
    }
}
