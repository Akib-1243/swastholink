<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalOrganizations\Models;

use App\Modules\Interoperability\ExternalOrganizations\Enums\ExternalOrganizationStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `external_organizations`.
 *
 * @property string $id
 * @property string $external_system_id
 * @property string|null $organization_id
 * @property string|null $facility_id
 * @property string $external_key
 * @property string $external_name
 * @property ExternalOrganizationStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class ExternalOrganization extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'external_organizations';

    protected $fillable = [
        'external_system_id',
        'organization_id',
        'facility_id',
        'external_key',
        'external_name',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'unmatched'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'status' => ExternalOrganizationStatus::class,
        ];
    }
}
