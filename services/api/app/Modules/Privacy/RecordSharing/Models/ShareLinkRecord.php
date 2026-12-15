<?php

declare(strict_types=1);

namespace App\Modules\Privacy\RecordSharing\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $record_id
 */
final class ShareLinkRecord extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = ['record_id'];
}
