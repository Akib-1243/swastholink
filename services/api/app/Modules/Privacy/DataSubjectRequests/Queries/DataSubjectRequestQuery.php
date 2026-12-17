<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Queries;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\DataSubjectRequests\Models\DataSubjectRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** A person's own requests. */
final class DataSubjectRequestQuery
{
    /**
     * @param  array{requestType?: string|null, status?: string|null}  $filters
     * @return LengthAwarePaginator<int, DataSubjectRequest>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['requestType'] ?? null, fn ($q, $type) => $q->where('request_type', $type))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<DataSubjectRequest>
     */
    public function visibleTo(User $user): Builder
    {
        return DataSubjectRequest::query()->where('user_id', $user->id);
    }

    /**
     * One request the caller may answer.
     *
     * Staff answer any request of the platform, so the scope is the request
     * itself. A request that is not there is not found.
     */
    public function find(User $user, string $id): DataSubjectRequest
    {
        return DataSubjectRequest::query()->findOrFail($id);
    }
}
