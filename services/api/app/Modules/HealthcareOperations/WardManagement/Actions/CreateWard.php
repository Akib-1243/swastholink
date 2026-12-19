<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WardManagement\Actions;

use App\Modules\HealthcareOperations\WardManagement\Models\Ward;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Clinical\HospitalWriteGuard;

/**
 * Adds a ward to a facility the actor works in.
 *
 * Call inside the request's transaction.
 */
final class CreateWard
{
    public function __construct(
        private HospitalWriteGuard $guard,
    ) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     * @return array{0: Ward, 1: string} the record and its workspace
     */
    public function handle(array $input, User $actor): array
    {
        $workspaceId = $this->guard->facility($actor, $input['facilityId']);
        $this->guard->department($input['departmentId'] ?? null, $workspaceId);
        abort_if(Ward::query()->where('facility_id', $input['facilityId'])->where('code', $input['code'])->exists(), 409, 'The facility already has a ward with this code.');

        $record = Ward::query()->create([
            'facility_id' => $input['facilityId'],
            'department_id' => $input['departmentId'] ?? null,
            'code' => $input['code'],
            'name' => $input['name'],
            'ward_type' => $input['wardType'],
            'gender_rule' => $input['genderRule'] ?? 'any',
        ]);

        return [$record->refresh(), $workspaceId];
    }
}
