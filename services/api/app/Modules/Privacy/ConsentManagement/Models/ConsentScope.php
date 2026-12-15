<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One kind of record, or one single record. There is no "everything".
 *
 * @property string $id
 * @property string $consent_id
 * @property string|null $record_kind
 * @property string|null $record_id
 * @property string $action
 */
final class ConsentScope extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = ['record_kind', 'record_id', 'action'];
}
