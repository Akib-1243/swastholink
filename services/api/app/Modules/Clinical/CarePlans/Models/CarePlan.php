<?php

declare(strict_types=1);

namespace App\Modules\Clinical\CarePlans\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;

/**
 * The agreed course of treatment for a patient.
 *
 * @property string $title
 * @property string|null $goal_text
 * @property string|null $starts_on
 * @property string|null $ends_on
 */
final class CarePlan extends ClinicalEntry
{
    protected $table = 'care_plans';

    protected $fillable = ['title', 'goal_text', 'starts_on', 'ends_on'];

    protected function casts(): array
    {
        return ['starts_on' => 'date:Y-m-d', 'ends_on' => 'date:Y-m-d'];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::CarePlan;
    }
}
