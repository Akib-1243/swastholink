<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticProcessing\Models;

use App\Modules\Diagnostics\DiagnosticOrders\Models\DiagnosticWorkRecord;
use App\Modules\Diagnostics\DiagnosticProcessing\Enums\ProcessingOutcome;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One thing that happened to a test on its way. Never changed or deleted.
 *
 * @property string|null $actor_id
 * @property string $step
 * @property ProcessingOutcome $outcome
 * @property string|null $note
 * @property Carbon $occurred_at
 * @property-read User|null $actor
 */
final class DiagnosticProcessingEvent extends DiagnosticWorkRecord
{
    public const null UPDATED_AT = null;

    protected $fillable = ['order_item_id', 'actor_id', 'step', 'outcome', 'note', 'occurred_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['outcome' => ProcessingOutcome::class, 'occurred_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
