<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reviews\Models;

use App\Modules\HealthcareAccess\Reviews\Enums\ReviewReportStatus;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A report that a review should be looked at again.
 *
 * @property string $id
 * @property string $review_id
 * @property string $reported_by
 * @property string $reason_code
 * @property string|null $details
 * @property string $status
 * @property string|null $decided_by
 * @property int $version
 */
final class ReviewReport extends Model
{
    use HasUuids;
    use HasVersion;

    protected $fillable = ['review_id', 'reported_by', 'reason_code', 'details', 'status', 'decided_by', 'decided_at'];

    protected $table = 'review_reports';

    protected $attributes = ['status' => 'open', 'version' => 1];

    protected $casts = [
        'decided_at' => 'immutable_datetime',
        'version' => 'integer',
    ];

    /** The state, as an enum. */
    public function state(): ?ReviewReportStatus
    {
        return ReviewReportStatus::tryFrom((string) $this->status);
    }

    /**
     * @return BelongsTo<Review, $this>
     */
    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class, 'review_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
