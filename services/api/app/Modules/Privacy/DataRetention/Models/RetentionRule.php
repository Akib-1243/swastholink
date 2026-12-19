<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Models;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\DataRetention\Enums\RetentionStatus;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * How long one kind of record is kept, and what happens then. Nothing is deleted by reading or approving a rule.
 *
 * @property string $id
 * @property string $record_kind
 * @property string $jurisdiction
 * @property string $policy_version
 * @property int|null $retention_days
 * @property string $action
 * @property string $legal_basis
 * @property string|null $approved_by
 * @property RetentionStatus $status
 * @property int $version
 */
final class RetentionRule extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['record_kind', 'jurisdiction', 'policy_version', 'retention_days', 'action', 'legal_basis', 'approved_by', 'status'];

    protected $attributes = ['status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['retention_days' => 'integer', 'status' => RetentionStatus::class];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
