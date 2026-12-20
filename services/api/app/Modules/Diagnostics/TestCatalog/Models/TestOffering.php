<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\TestCatalog\Models;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Shared\Concerns\HasVersion;
use App\Shared\ValueObjects\Money;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * One catalog test as a lab or clinic offers it: where, how fast, how to prepare,
 * and whether a collector can come home. Its price lives in `service_prices`.
 *
 * @property string $id
 * @property string $test_id
 * @property string $workspace_id
 * @property string|null $facility_id
 * @property int|null $turnaround_hours
 * @property string|null $preparation_text
 * @property bool $home_collection
 * @property string $publication_status
 * @property int $version
 * @property Carbon|null $platform_suspended_at
 * @property string|null $platform_suspension_reason
 */
final class TestOffering extends Model
{
    use HasUuids, HasVersion;

    protected $table = 'test_offerings';

    protected $fillable = ['test_id', 'workspace_id', 'facility_id', 'turnaround_hours', 'preparation_text', 'home_collection', 'publication_status', 'platform_suspended_at', 'platform_suspension_reason'];

    protected $attributes = ['publication_status' => 'draft', 'home_collection' => false, 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['platform_suspended_at' => 'datetime', 'turnaround_hours' => 'integer', 'home_collection' => 'boolean', 'version' => 'integer'];
    }

    /**
     * @return BelongsTo<DiagnosticTest, $this>
     */
    public function test(): BelongsTo
    {
        return $this->belongsTo(DiagnosticTest::class, 'test_id');
    }

    /**
     * @return BelongsTo<HealthcareFacility, $this>
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(HealthcareFacility::class, 'facility_id');
    }

    /**
     * @return BelongsTo<Workspace, $this>
     */
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class, 'workspace_id');
    }

    /** The price in force now, or null when none is set. */
    public function currentPrice(): ?Money
    {
        $row = DB::table('service_prices')->where('test_offering_id', $this->id)
            ->where('effective_from', '<=', now())
            ->where(fn ($q) => $q->whereNull('effective_until')->orWhere('effective_until', '>', now()))
            ->orderByDesc('effective_from')->first(['amount_minor', 'currency']);

        return $row === null ? null : Money::fromMinor((int) $row->amount_minor, (string) $row->currency);
    }
}
