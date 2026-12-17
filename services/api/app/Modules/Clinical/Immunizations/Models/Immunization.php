<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Immunizations\Models;

use App\Modules\Clinical\Immunizations\Enums\ImmunizationStatus;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use Illuminate\Support\Carbon;

/**
 * One vaccine dose, given or not given.
 *
 * @property string|null $encounter_id
 * @property string $vaccine_code_system
 * @property string $vaccine_code
 * @property string $display
 * @property int|null $dose_number
 * @property string|null $lot_number
 * @property Carbon $administered_at
 * @property string|null $administered_by
 * @property string|null $site_code
 * @property string|null $route_code
 * @property ImmunizationStatus $status
 */
final class Immunization extends ClinicalEntry
{
    protected $table = 'immunizations';

    protected $fillable = ['encounter_id', 'vaccine_code_system', 'vaccine_code', 'display', 'dose_number', 'lot_number',
        'administered_at', 'administered_by', 'site_code', 'route_code', 'status'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['dose_number' => 'integer', 'administered_at' => 'datetime', 'status' => ImmunizationStatus::class];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::Immunization;
    }
}
