<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\NursingManagement\Queries;

use App\Modules\HealthcareOperations\NursingManagement\Models\NursingNote;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** The nursing notes the actor may read. */
final class NursingNoteQuery
{
    public function __construct(private WorkspaceClinicalAccess $access) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, NursingNote>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['stayId'] ?? null, fn ($q, $id) => $q->where('stay_id', $id))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<NursingNote>
     */
    public function visibleTo(User $user): Builder
    {
        return NursingNote::query()->whereIn('record_id', function ($query) use ($user): void {
            $query->select('id')->from('patient_records')
                ->whereIn('workspace_id', $this->access->readableWorkspaceIds($user));
        });
    }
}
