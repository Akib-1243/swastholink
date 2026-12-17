<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\PreventiveHealth\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\PersonalHealth\PreventiveHealth\Enums\PreventivePlanStatus;
use Illuminate\Support\Carbon;

/**
 * Something that keeps the patient well and should be done by a date, for example a vaccine or a screening.
 *
 * @property string $patient_id
 * @property string $workspace_id
 * @property string $intervention_code
 * @property string $title
 * @property Carbon|null $due_on
 * @property string|null $completed_record_id
 * @property PreventivePlanStatus $status
 */
final class PreventiveHealthPlan extends CareRecord
{
    protected $fillable = ['patient_id', 'workspace_id', 'intervention_code', 'title', 'due_on', 'completed_record_id', 'status'];

    protected $attributes = ['status' => 'due', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['due_on' => 'date:Y-m-d', 'status' => PreventivePlanStatus::class];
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
