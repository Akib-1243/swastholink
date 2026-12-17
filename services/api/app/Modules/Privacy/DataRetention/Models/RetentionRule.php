<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * How long a kind of data is kept.
 *
 * A rule is policy, not personal data, so it is not tied to one person. A
 * legal hold on a rule keeps the data longer than the rule would.
 *
 * @property string $id
 * @property string $scope
 * @property int $retention_days
 * @property Carbon|null $reviewed_at
 * @property int|null $reviewed_by
 * @property int $version
 */
final class RetentionRule extends Model
{
    use HasUuids;

    protected $table = 'retention_rules';

    protected $fillable = ['scope', 'retention_days', 'reviewed_at', 'reviewed_by'];

    protected $attributes = ['version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'retention_days' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<LegalHold, $this>
     */
    public function legalHolds(): HasMany
    {
        return $this->hasMany(LegalHold::class, 'scope_id')->orderBy('placed_at')->orderBy('id');
    }

    /** A hold that has not been released keeps the data past its rule. */
    public function onHold(): bool
    {
        return $this->legalHolds->contains(fn (LegalHold $hold): bool => $hold->released_at === null);
    }
}
