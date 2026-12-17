<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\FollowUps\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\FollowUps\Enums\FollowUpStatus;
use Illuminate\Support\Carbon;

/**
 * The patient should come back by a date. It needs no episode, so every doctor can use it after a visit.
 *
 * @property string $patient_id
 * @property string $workspace_id
 * @property string|null $episode_id
 * @property string|null $source_encounter_id
 * @property string|null $appointment_id
 * @property string|null $reason
 * @property Carbon $due_on
 * @property FollowUpStatus $status
 */
final class FollowUp extends CareRecord
{
    protected $fillable = ['patient_id', 'workspace_id', 'episode_id', 'source_encounter_id', 'appointment_id', 'reason', 'due_on', 'status'];

    protected $attributes = ['status' => 'due', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['due_on' => 'date:Y-m-d', 'status' => FollowUpStatus::class];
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
