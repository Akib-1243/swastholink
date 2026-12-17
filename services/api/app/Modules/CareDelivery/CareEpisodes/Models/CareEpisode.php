<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Models;

use App\Modules\CareDelivery\CareEpisodes\Enums\CareEpisodeStatus;
use Illuminate\Support\Carbon;

/**
 * One stretch of care for one problem. Visits, tasks and the other care records belong to it.
 *
 * @property string $patient_id
 * @property string $workspace_id
 * @property string|null $enrollment_id
 * @property string|null $lead_professional_id
 * @property string $title
 * @property Carbon $starts_at
 * @property Carbon|null $ends_at
 * @property CareEpisodeStatus $status
 */
final class CareEpisode extends CareRecord
{
    protected $fillable = ['patient_id', 'workspace_id', 'enrollment_id', 'lead_professional_id', 'title', 'starts_at', 'ends_at', 'status'];

    protected $attributes = ['status' => 'planned', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'status' => CareEpisodeStatus::class];
    }

    public function patientId(): string
    {
        return $this->patient_id;
    }

    public function workspaceId(): string
    {
        return $this->workspace_id;
    }

    public function isOpen(): bool
    {
        return ! in_array($this->status, [CareEpisodeStatus::Completed, CareEpisodeStatus::Cancelled], true);
    }
}
