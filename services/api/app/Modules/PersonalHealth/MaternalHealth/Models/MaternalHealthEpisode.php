<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\MaternalHealth\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\PersonalHealth\MaternalHealth\Enums\MaternalEpisodeStatus;
use Illuminate\Support\Carbon;

/**
 * The care of one pregnancy.
 *
 * @property string $patient_id
 * @property string $workspace_id
 * @property string|null $lead_professional_id
 * @property Carbon $started_on
 * @property Carbon|null $last_menstrual_on
 * @property Carbon|null $estimated_due_on
 * @property Carbon|null $ended_on
 * @property string|null $outcome_code
 * @property MaternalEpisodeStatus $status
 */
final class MaternalHealthEpisode extends CareRecord
{
    protected $fillable = ['patient_id', 'workspace_id', 'lead_professional_id', 'started_on', 'last_menstrual_on', 'estimated_due_on', 'ended_on', 'outcome_code', 'status'];

    protected $attributes = ['status' => 'active', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['started_on' => 'date:Y-m-d', 'last_menstrual_on' => 'date:Y-m-d', 'estimated_due_on' => 'date:Y-m-d', 'ended_on' => 'date:Y-m-d', 'status' => MaternalEpisodeStatus::class];
    }

    public function patientId(): string
    {
        return $this->patient_id;
    }

    public function workspaceId(): string
    {
        return $this->workspace_id;
    }
}
