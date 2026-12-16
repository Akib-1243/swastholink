<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Rehabilitation\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\EpisodeRecord;
use App\Modules\CareDelivery\Rehabilitation\Enums\RehabilitationSessionStatus;
use Illuminate\Support\Carbon;

/**
 * @property string $professional_id
 * @property Carbon $scheduled_at
 * @property int $session_number
 * @property string|null $note_record_id
 * @property RehabilitationSessionStatus $status
 */
final class RehabilitationSession extends EpisodeRecord
{
    protected $fillable = ['episode_id', 'professional_id', 'scheduled_at', 'session_number', 'note_record_id', 'status'];

    protected $attributes = ['status' => 'planned', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime', 'session_number' => 'integer', 'status' => RehabilitationSessionStatus::class];
    }
}
