<?php

declare(strict_types=1);

namespace App\Modules\Finance\Insurance\Models;

use App\Modules\Finance\Insurance\Enums\InsurerStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `insurers`.
 *
 * @property string $id
 * @property string $organization_id
 * @property string $insurer_code
 * @property InsurerStatus $status
 * @property string|null $claims_phone_e164
 * @property string|null $website_url
 * @property bool $cashless_supported
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Insurer extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'insurers';

    protected $fillable = [
        'organization_id',
        'insurer_code',
        'status',
        'claims_phone_e164',
        'website_url',
        'cashless_supported',
    ];

    protected $attributes = ['version' => 1, 'status' => 'active', 'cashless_supported' => false];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cashless_supported' => 'boolean',
            'version' => 'integer',
            'status' => InsurerStatus::class,
        ];
    }
}
