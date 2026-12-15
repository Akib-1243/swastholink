<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Observations\Models;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;

/**
 * One measured or observed fact, such as a temperature, with exactly one value.
 *
 * @property string|null $encounter_id
 * @property string|null $code_system
 * @property string|null $code
 * @property string $display
 * @property string $value_kind
 * @property string|null $value_numeric
 * @property string|null $value_text
 * @property bool|null $value_boolean
 * @property string|null $unit
 * @property string|null $unit_system
 * @property string|null $unit_code
 * @property string|null $value_code_system
 * @property string|null $value_code
 * @property string|null $interpretation
 * @property string|null $reference_range
 */
final class Observation extends ClinicalEntry
{
    protected $table = 'observations';

    protected $fillable = ['encounter_id', 'code_system', 'code', 'display', 'value_kind', 'value_numeric', 'value_text', 'value_boolean', 'unit', 'unit_system', 'unit_code',
        'value_code_system', 'value_code', 'interpretation', 'reference_range'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['value_numeric' => 'decimal:6', 'value_boolean' => 'boolean'];
    }

    public static function kind(): ClinicalRecordKind
    {
        return ClinicalRecordKind::Observation;
    }

    /** Numbers are returned as text, so no measurement is rounded on the way. */
    public function value(): string|bool|null
    {
        return match ($this->value_kind) {
            'numeric' => rtrim(rtrim((string) $this->value_numeric, '0'), '.'),
            'boolean' => $this->value_boolean,
            default => $this->value_text,
        };
    }
}
