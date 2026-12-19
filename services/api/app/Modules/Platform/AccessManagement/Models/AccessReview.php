<?php

declare(strict_types=1);

namespace App\Modules\Platform\AccessManagement\Models;

use App\Modules\Platform\AccessManagement\Enums\AccessReviewDecision;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Models\Membership;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One check of whether a member still needs their access.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $membership_id
 * @property string $reviewer_id
 * @property AccessReviewDecision $decision
 * @property string|null $comment
 * @property Carbon $reviewed_at
 * @property int $version
 */
final class AccessReview extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['workspace_id', 'membership_id', 'reviewer_id', 'decision', 'comment', 'reviewed_at'];

    protected $attributes = ['version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['decision' => AccessReviewDecision::class, 'reviewed_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<Membership, $this>
     */
    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class, 'membership_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
