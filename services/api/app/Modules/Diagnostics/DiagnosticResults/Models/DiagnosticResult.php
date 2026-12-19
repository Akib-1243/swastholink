<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticResults\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One observation in a report.
 *
 * @property string $report_id
 * @property string $observation_id
 */
final class DiagnosticResult extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $table = 'diagnostic_result_items';

    protected $fillable = ['observation_id', 'order_item_id'];
}
