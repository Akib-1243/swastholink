<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reviews\Queries;

use App\Modules\HealthcareAccess\Bookings\Models\Booking;
use App\Modules\HealthcareAccess\Reviews\Models\Review;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * The reviews the signed-in account may read.
 *
 * A review names one visit or booking. The account that wrote it may read it,
 * and so may the provider whose service it is about.
 */
final class ReviewQuery
{
    /**
     * @return LengthAwarePaginator<int, Review>
     */
    public function paginate(User $user, int $perPage, ?string $moderationStatus = null, array $providerWorkspaceIds = []): LengthAwarePaginator
    {
        return Review::query()
            ->where(function (Builder $query) use ($user, $providerWorkspaceIds): void {
                $query->where('author_id', $user->id);

                if ($providerWorkspaceIds !== []) {
                    $query->orWhereIn('booking_id', $this->bookingIdsIn($providerWorkspaceIds));
                }
            })
            ->when($moderationStatus !== null && $moderationStatus !== '', fn (Builder $query) => $query->where('moderation_status', $moderationStatus))
            ->orderByDesc('created_at')->orderBy('id')
            ->paginate($perPage);
    }

    /** One review the account may read. */
    public function find(User $user, string $id, array $providerWorkspaceIds = []): Review
    {
        return Review::query()
            ->where(function (Builder $query) use ($user, $providerWorkspaceIds): void {
                $query->where('author_id', $user->id);

                if ($providerWorkspaceIds !== []) {
                    $query->orWhereIn('booking_id', $this->bookingIdsIn($providerWorkspaceIds));
                }
            })
            ->findOrFail($id);
    }

    /**
     * The bookings served by the given workspaces.
     *
     * @param  list<string>  $workspaceIds
     * @return list<string>
     */
    private function bookingIdsIn(array $workspaceIds): array
    {
        return Booking::query()
            ->whereIn('workspace_id', $workspaceIds)
            ->pluck('id')
            ->all();
    }
}
