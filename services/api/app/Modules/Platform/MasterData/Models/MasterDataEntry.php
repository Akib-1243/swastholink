<?php

declare(strict_types=1);

namespace App\Modules\Platform\MasterData\Models;

use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One value of a short shared list, such as a blood group.
 *
 * @property string $id
 * @property string $namespace
 * @property string $code
 * @property string $display
 * @property string|null $display_bn
 * @property string $release
 * @property string $status
 * @property int $version
 */
final class MasterDataEntry extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['namespace', 'code', 'display', 'display_bn', 'release', 'status'];

    protected $attributes = ['status' => 'active', 'version' => 1];
}
