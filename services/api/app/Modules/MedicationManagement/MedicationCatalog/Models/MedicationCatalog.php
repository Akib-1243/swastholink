<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationCatalog\Models;

use App\Modules\MedicationManagement\MedicationCatalog\Enums\MedicationStatus;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One medicine of the shared list, as the national list names it.
 *
 * @property string $id
 * @property string $code_system
 * @property string $code
 * @property string $generic_name
 * @property string|null $brand_name
 * @property string|null $strength
 * @property string|null $form
 * @property string|null $route_code
 * @property string|null $manufacturer
 * @property bool $prescription_required
 * @property bool $is_antibiotic
 * @property bool $is_controlled
 * @property string $release
 * @property MedicationStatus $status
 * @property int $version
 */
final class MedicationCatalog extends Model
{
    use HasUuids;
    use HasVersion;

    public const array CODE_SYSTEMS = ['dgda', 'rxnorm', 'snomed-ct'];

    protected $table = 'medication_catalog';

    protected $fillable = ['code_system', 'code', 'generic_name', 'brand_name', 'strength', 'form', 'route_code', 'manufacturer',
        'prescription_required', 'is_antibiotic', 'is_controlled', 'release', 'status'];

    protected $attributes = ['prescription_required' => false, 'is_antibiotic' => false, 'is_controlled' => false, 'status' => 'active', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['prescription_required' => 'boolean', 'is_antibiotic' => 'boolean', 'is_controlled' => 'boolean', 'status' => MedicationStatus::class];
    }

    /** The name a prescription keeps, even if the list changes later. */
    public function label(): string
    {
        $name = $this->brand_name === null ? $this->generic_name : "{$this->brand_name} ({$this->generic_name})";

        return mb_substr(trim("{$name} {$this->strength} {$this->form}"), 0, 255);
    }

    /** Antibiotics and controlled medicine always need one, whatever the list says. */
    public function needsPrescription(): bool
    {
        return $this->prescription_required || $this->is_antibiotic || $this->is_controlled;
    }

    /** The same substance, strength and form, from any maker. */
    public function equals(self $other): bool
    {
        $key = fn (self $medicine): array => array_map(fn (?string $part): string => mb_strtolower(trim((string) $part)), [$medicine->generic_name, $medicine->strength, $medicine->form]);

        return $key($this) === $key($other);
    }
}
