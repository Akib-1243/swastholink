<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\PrehospitalCare\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `prehospital_records`.
 *
 * @property string $id
 * @property string $record_id
 * @property string $response_id
 * @property string $author_id
 * @property string $findings
 * @property string|null $treatment
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class PrehospitalRecord extends Model
{
    use HasUuids;

    protected $table = 'prehospital_records';

    protected $fillable = [
        'record_id',
        'response_id',
        'author_id',
        'findings',
        'treatment',
    ];

    protected $attributes = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
        ];
    }
}
