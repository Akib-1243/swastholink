<?php

declare(strict_types=1);

namespace App\Modules\Clinical\CarePlans\Models;

use App\Modules\Clinical\CarePlans\Enums\CarePlanStatus;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use Illuminate\Support\Carbon;

/**
 * What the patient and the clinic want to reach, and when. It starts as a draft.
 *
 * @property string $title
 * @property string $goal_text
 * @property Carbon $starts_on
 * @property Carbon|null $ends_on
 * @property CarePlanStatus $status
 */
final class CarePlan extends ClinicalEntry
{
    protected $table = 'care_plans';

    protected $fillable = ['title', 'goal_text', 'starts_on', 'ends_on', 'status'];

    protected $attributes = ['status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['starts_on' => 'date', 'ends_on' => 'date', 'status' => CarePlanStatus::class];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::CarePlan;
    }
}
