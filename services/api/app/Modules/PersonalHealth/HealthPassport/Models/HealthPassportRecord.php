<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthPassport\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $record_id
 * @property int $record_version
 */
final class HealthPassportRecord extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = ['record_id', 'record_version'];

    protected $casts = ['record_version' => 'integer'];
}
