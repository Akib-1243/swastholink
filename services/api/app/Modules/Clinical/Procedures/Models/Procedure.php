<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Procedures\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\Procedures\Enums\ProcedureStatus;
use Illuminate\Support\Carbon;

/**
 * Something that was done to the patient, such as an operation.
 *
 * @property string|null $encounter_id
 * @property string|null $code_system
 * @property string|null $code
 * @property string $display
 * @property Carbon $performed_at
 * @property string|null $performed_by
 * @property string|null $outcome
 * @property ProcedureStatus $status
 */
final class Procedure extends ClinicalEntry
{
    protected $table = 'procedures';

    protected $fillable = ['encounter_id', 'code_system', 'code', 'display', 'performed_at', 'performed_by', 'outcome', 'status'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['performed_at' => 'datetime', 'status' => ProcedureStatus::class];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::Procedure;
    }
}
