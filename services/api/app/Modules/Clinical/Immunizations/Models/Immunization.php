<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Immunizations\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalStatus;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;

/**
 * A vaccine the patient was given.
 *
 * @property string $display
 * @property ClinicalStatus $clinical_status
 * @property string|null $coding_system
 * @property string|null $code
 * @property string|null $lot_number
 * @property string|null $manufacturer
 * @property string|null $site
 * @property string|null $route
 */
final class Immunization extends ClinicalEntry
{
    protected $table = 'immunizations';

    protected $fillable = ['display', 'clinical_status', 'coding_system', 'code', 'lot_number', 'manufacturer', 'site', 'route'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['clinical_status' => ClinicalStatus::class];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::Immunization;
    }
}
