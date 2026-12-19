<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\HomeCare\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\EpisodeRecord;
use App\Modules\CareDelivery\HomeCare\Enums\HomeCarePlanStatus;

/**
 * @property string|null $access_notes_encrypted
 * @property string|null $instructions
 * @property HomeCarePlanStatus $status
 */
final class HomeCarePlan extends EpisodeRecord
{
    protected $fillable = ['episode_id', 'access_notes_encrypted', 'instructions', 'status', 'address_id'];

    protected $attributes = ['status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['access_notes_encrypted' => 'encrypted', 'status' => HomeCarePlanStatus::class];
    }
}
