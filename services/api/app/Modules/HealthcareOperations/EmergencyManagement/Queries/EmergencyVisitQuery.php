<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EmergencyManagement\Queries;

use App\Modules\HealthcareOperations\EmergencyManagement\Models\EmergencyVisit;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The emergency visits the actor may read. */
final class EmergencyVisitQuery
{
    public function __construct(private WorkspaceClinicalAccess $access) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, EmergencyVisit>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<EmergencyVisit>
     */
    public function visibleTo(User $user): Builder
    {
        return EmergencyVisit::query()->whereIn('encounter_id', function ($query) use ($user): void {
            $query->select('id')->from('encounters')
                ->whereIn('record_id', function ($records) use ($user): void {
                    $records->select('id')->from('patient_records')
                        ->whereIn('workspace_id', $this->access->readableWorkspaceIds($user));
                });
        });
    }
}
