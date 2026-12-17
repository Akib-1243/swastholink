<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEnrollment\Models;

use App\Modules\CareDelivery\CareEnrollment\Enums\CareEnrollmentStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CarePrograms\Models\CareProgram;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $program_id
 * @property string $patient_id
 * @property Carbon $enrolled_at
 * @property Carbon|null $ended_at
 * @property string|null $end_reason_code
 * @property CareEnrollmentStatus $status
 * @property-read CareProgram $program
 */
final class CareEnrollment extends CareRecord
{
    protected $fillable = ['program_id', 'patient_id', 'enrolled_at', 'ended_at', 'end_reason_code', 'status'];

    protected $attributes = ['status' => 'active', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['enrolled_at' => 'datetime', 'ended_at' => 'datetime', 'status' => CareEnrollmentStatus::class];
    }

    /**
     * @return BelongsTo<CareProgram, $this>
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(CareProgram::class, 'program_id');
    }

    public function patientId(): string
    {
        return $this->patient_id;
    }

    public function workspaceId(): string
    {
        return $this->program->workspace_id;
    }
}
