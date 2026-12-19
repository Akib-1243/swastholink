<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Models;

use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\Diagnostics\DiagnosticOrders\Enums\DiagnosticOrderPriority;
use App\Modules\Diagnostics\DiagnosticOrders\Enums\DiagnosticOrderStatus;
use App\Modules\Diagnostics\DiagnosticResults\Models\DiagnosticReport;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Tests a professional asked for. Without items it is only a name, which no laboratory can work on here.
 *
 * @property string $workspace_id
 * @property string $professional_id
 * @property string $patient_id
 * @property string $test_name
 * @property string|null $performing_workspace_id
 * @property DiagnosticOrderPriority $priority
 * @property string|null $clinical_reason
 * @property string|null $result_id
 * @property DiagnosticOrderStatus $status
 * @property-read DiagnosticReport|null $report
 */
final class DiagnosticOrder extends CareRecord
{
    protected $fillable = ['workspace_id', 'professional_id', 'patient_id', 'test_name', 'performing_workspace_id', 'priority', 'clinical_reason', 'result_id', 'status', 'encounter_id', 'ordered_at'];

    protected $attributes = ['status' => 'ordered', 'priority' => 'routine', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['priority' => DiagnosticOrderPriority::class, 'status' => DiagnosticOrderStatus::class, 'ordered_at' => 'datetime'];
    }

    /**
     * @return HasMany<DiagnosticOrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(DiagnosticOrderItem::class, 'order_id')->orderBy('position');
    }

    /**
     * @return BelongsTo<DiagnosticReport, $this>
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(DiagnosticReport::class, 'result_id');
    }

    public function patientId(): string
    {
        return $this->patient_id;
    }

    public function workspaceId(): string
    {
        return $this->workspace_id;
    }
}
