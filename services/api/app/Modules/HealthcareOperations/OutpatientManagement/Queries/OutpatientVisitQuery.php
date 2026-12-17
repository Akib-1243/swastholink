<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OutpatientManagement\Queries;

use App\Modules\HealthcareOperations\OutpatientManagement\Models\OutpatientVisit;
use App\Shared\Clinical\RecordScope;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The outpatient visits the actor may read. */
final class OutpatientVisitQuery
{
    public function __construct(
        private WorkspaceClinicalAccess $access,
        private RecordScope $scope,
    ) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, OutpatientVisit>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<OutpatientVisit>
     */
    public function visibleTo(User $user): Builder
    {
        return OutpatientVisit::query()->whereIn('encounter_id', function ($query) use ($user): void {
            $query->select('id')->from('encounters')
                ->whereIn('record_id', function ($records) use ($user): void {
                    $records->select('id')->from('patient_records')
                        ->whereIn('workspace_id', $this->access->readableWorkspaceIds($user));
                });
        });
    }
}
