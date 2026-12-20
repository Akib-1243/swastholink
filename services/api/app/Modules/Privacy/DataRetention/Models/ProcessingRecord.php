<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Models;

use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * One record of processing activity (PDPO s.18–19): what is processed, why, and for how long it is kept.
 *
 * @property string $id
 * @property string|null $workspace_id
 * @property string $purpose
 * @property list<string> $data_categories
 * @property string $legal_basis
 * @property int $retention_days
 * @property bool $cross_border_transfer
 * @property string $recorded_by
 * @property Carbon|null $reviewed_at
 * @property int $version
 */
final class ProcessingRecord extends Model
{
    use HasUuids, HasVersion;

    /** The legal bases a processing record may cite. */
    public const array LEGAL_BASES = ['consent', 'contract', 'legal_obligation', 'vital_interest', 'public_task', 'legitimate_interest'];

    /** PDPO s.18–19: a record is kept for at least five years. */
    public const int MIN_RETENTION_DAYS = 1825;

    protected $table = 'processing_records';

    protected $fillable = ['workspace_id', 'purpose', 'data_categories', 'legal_basis', 'retention_days',
        'cross_border_transfer', 'recorded_by', 'reviewed_at'];

    protected $attributes = ['version' => 1, 'cross_border_transfer' => false];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data_categories' => 'array',
            'retention_days' => 'integer',
            'cross_border_transfer' => 'boolean',
            'reviewed_at' => 'datetime',
            'version' => 'integer',
        ];
    }
}
