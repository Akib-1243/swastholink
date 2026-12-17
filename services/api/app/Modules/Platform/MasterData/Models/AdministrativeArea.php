<?php

declare(strict_types=1);

namespace App\Modules\Platform\MasterData\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A division, district or upazila from the national code list.
 *
 * @property string $id
 * @property string $level
 * @property string $code
 * @property string|null $parent_id
 * @property string $name_en
 * @property string|null $name_bn
 * @property string $status
 * @property string $source_version
 */
final class AdministrativeArea extends Model
{
    use HasUuids;

    /** The list name under which areas are read through the master data API. */
    public const string LIST = 'administrative_area';

    public const array LEVELS = ['division', 'district', 'upazila'];

    protected $fillable = ['level', 'code', 'parent_id', 'name_en', 'name_bn', 'status', 'source_version'];

    protected $attributes = ['status' => 'active'];
}
