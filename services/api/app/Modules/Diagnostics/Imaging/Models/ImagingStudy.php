<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Imaging\Models;

use App\Modules\Diagnostics\DiagnosticOrders\Models\DiagnosticWorkRecord;
use App\Modules\Diagnostics\Imaging\Enums\ImagingModality;
use App\Modules\Diagnostics\Imaging\Enums\ImagingStudyStatus;
use Illuminate\Support\Carbon;

/**
 * One imaging study. It keeps the number of the study; the images stay in the hospital's own system.
 *
 * @property string $study_uid
 * @property ImagingModality $modality
 * @property string|null $body_site
 * @property Carbon|null $performed_at
 * @property ImagingStudyStatus $status
 */
final class ImagingStudy extends DiagnosticWorkRecord
{
    protected $fillable = ['order_item_id', 'study_uid', 'modality', 'body_site', 'performed_at', 'status'];

    protected $attributes = ['status' => 'scheduled', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['modality' => ImagingModality::class, 'performed_at' => 'datetime', 'status' => ImagingStudyStatus::class];
    }
}
