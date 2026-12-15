<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\TestCatalog\Models;

use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A kind of diagnostic test, such as a complete blood count. It does not say who provides it.
 *
 * @property string $id
 * @property string $code
 * @property string $name
 * @property string $slug
 * @property string|null $specimen_type
 * @property string $status
 * @property int $version
 */
final class DiagnosticTest extends Model
{
    use HasUuids, HasVersion;

    protected $table = 'test_catalog';

    protected $fillable = ['code', 'name', 'slug', 'specimen_type', 'status'];

    protected $attributes = ['status' => 'active', 'version' => 1];
}
