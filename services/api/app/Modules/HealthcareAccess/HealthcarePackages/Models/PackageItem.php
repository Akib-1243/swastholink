<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\HealthcarePackages\Models;

use App\Modules\Diagnostics\TestCatalog\Models\DiagnosticTest;
use App\Modules\HealthcareAccess\ServiceCatalog\Models\HealthcareService;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Exactly one service or one test.
 *
 * @property string $id
 * @property string $package_id
 * @property string|null $service_id
 * @property string|null $test_id
 * @property int $quantity
 */
final class PackageItem extends Model
{
    use HasUuids;

    protected $fillable = ['service_id', 'test_id', 'quantity'];

    /**
     * @return BelongsTo<HealthcareService, $this>
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(HealthcareService::class, 'service_id');
    }

    /**
     * @return BelongsTo<DiagnosticTest, $this>
     */
    public function test(): BelongsTo
    {
        return $this->belongsTo(DiagnosticTest::class, 'test_id');
    }
}
