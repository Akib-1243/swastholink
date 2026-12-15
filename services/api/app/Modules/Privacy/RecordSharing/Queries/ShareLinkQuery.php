<?php

declare(strict_types=1);

namespace App\Modules\Privacy\RecordSharing\Queries;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use App\Modules\Privacy\RecordSharing\Models\ShareLink;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

final class ShareLinkQuery
{
    public function __construct(private ConsentEvaluationService $consents) {}

    /**
     * @return LengthAwarePaginator<int, ShareLink>
     */
    public function paginate(User $user, ?string $consentId, int $perPage): LengthAwarePaginator
    {
        return $this->madeBy($user)->when($consentId, fn ($q, $id) => $q->where('consent_id', $id))
            ->orderByDesc('created_at')->orderBy('id')->paginate($perPage);
    }

    /**
     * Shares of the user's own records. A provider opens a share with its token instead.
     *
     * @return Builder<ShareLink>
     */
    public function madeBy(User $user): Builder
    {
        return ShareLink::query()->with(['consent.recipientUser.professional', 'consent.recipientWorkspace', 'records'])
            ->whereIn('consent_id', Consent::query()->whereHas('patient', fn ($q) => $q->where('user_id', $user->id))->select('id'));
    }

    /** Null for an unknown, expired or revoked share, and for anyone the consent does not name. */
    public function openedBy(User $user, string $token): ?ShareLink
    {
        return ShareLink::query()->with('consent')->open()->where('token_hash', ShareLink::digest($token))
            ->whereIn('consent_id', $this->consents->activeFor($user)->select('consent_grants.id'))->first();
    }
}
