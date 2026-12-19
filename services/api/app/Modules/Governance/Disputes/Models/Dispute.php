<?php

declare(strict_types=1);

namespace App\Modules\Governance\Disputes\Models;

use App\Modules\Governance\Complaints\Models\Complaint;
use App\Modules\Governance\Disputes\Enums\DisputeStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A disagreement about a complaint, an invoice or a payment.
 *
 * A dispute is decided once, either in favour of the person who raised it or
 * against them, and the decision is kept.
 *
 * @property string $id
 * @property string|null $complaint_id
 * @property string|null $invoice_id
 * @property string|null $payment_id
 * @property string $workspace_id
 * @property string $raised_by
 * @property string $details
 * @property string|null $resolution
 * @property string|null $decided_by
 * @property \Illuminate\Support\Carbon|null $decided_at
 * @property DisputeStatus $status
 * @property int $version
 */
final class Dispute extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['complaint_id', 'invoice_id', 'payment_id', 'workspace_id', 'raised_by',
        'details', 'resolution', 'decided_by', 'decided_at', 'status'];

    protected $attributes = ['status' => 'open', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'decided_at' => 'immutable_datetime',
            'status' => DisputeStatus::class,
        ];
    }

    /**
     * @return BelongsTo<Complaint, $this>
     */
    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class, 'complaint_id');
    }
}
