<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareTransitions\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\EpisodeRecord;
use App\Modules\CareDelivery\CareTransitions\Enums\CareTransitionStatus;
use Illuminate\Support\Carbon;

/**
 * One workspace asks another to take over the care. It gives no access: the patient has to agree to that separately.
 *
 * @property string $from_workspace_id
 * @property string $to_workspace_id
 * @property string $requested_by
 * @property string|null $answered_by
 * @property Carbon|null $answered_at
 * @property CareTransitionStatus $status
 */
final class CareTransition extends EpisodeRecord
{
    protected $fillable = ['episode_id', 'from_workspace_id', 'to_workspace_id', 'requested_by', 'answered_by', 'answered_at', 'status', 'handover_document_id'];

    protected $attributes = ['status' => 'requested', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['answered_at' => 'datetime', 'status' => CareTransitionStatus::class];
    }
}
