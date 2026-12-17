<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataSubjectRequests\Services;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\DataSubjectRequests\Models\DataSubjectRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * The data-subject requests of the signed-in account.
 *
 * Every query is filtered by the signed-in user's own id, so one account can
 * never read another account's requests.
 */
final class DataSubjectRequestService
{
    /**
     * @return LengthAwarePaginator<int, DataSubjectRequest>
     */
    public function paginate(User $user, int $perPage, ?string $status = null, ?string $requestType = null): LengthAwarePaginator
    {
        return $this->ownedQuery($user)
            ->when($status !== null && $status !== '', fn (Builder $query) => $query->where('status', $status))
            ->when($requestType !== null && $requestType !== '', fn (Builder $query) => $query->where('request_type', $requestType))
            ->orderByDesc('created_at')->orderBy('id')
            ->paginate($perPage);
    }

    /** One request of the signed-in account. Another account's request is not found. */
    public function find(User $user, string $id): DataSubjectRequest
    {
        return $this->ownedQuery($user)->findOrFail($id);
    }

    /**
     * @return Builder<DataSubjectRequest>
     */
    private function ownedQuery(User $user): Builder
    {
        return DataSubjectRequest::query()->where('user_id', $user->id);
    }
}
