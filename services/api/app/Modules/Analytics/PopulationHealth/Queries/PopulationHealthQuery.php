<?php

declare(strict_types=1);

namespace App\Modules\Analytics\PopulationHealth\Queries;

use App\Modules\Analytics\Dashboards\Services\AnalyticsPrivacyService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

/**
 * Health across workspaces, for platform operations. Only counts, and small groups are hidden.
 * Read from the operational tables when asked; nothing is stored.
 */
final class PopulationHealthQuery
{
    public function __construct(private AnalyticsPrivacyService $privacy) {}

    /**
     * @return array<string, mixed>
     */
    public function summary(string $workspaceId, CarbonImmutable $from, CarbonImmutable $to): array
    {
        $patients = DB::table('patients')->where('status', 'active')
            ->whereIn('id', DB::table('patient_records')->where('workspace_id', $workspaceId)->select('patient_id'));
        $bands = (clone $patients)->whereNotNull('birth_date')->selectRaw(
            "case when birth_date > ?::date - interval '18 years' then 'under_18' when birth_date > ?::date - interval '40 years' then '18_39' when birth_date > ?::date - interval '65 years' then '40_64' else '65_plus' end as key, count(*) as total",
            array_fill(0, 3, $to->toDateString()))->groupBy('key')->get();
        $conditions = DB::table('conditions')->join('patient_records', 'patient_records.id', '=', 'conditions.record_id')
            ->where('patient_records.workspace_id', $workspaceId)->where('conditions.clinical_status', 'active')
            ->groupBy('conditions.code')->selectRaw('conditions.code as key, count(distinct patient_records.patient_id) as total')->orderByDesc('total')->limit(20)->get();

        return [
            'patients' => $this->privacy->count((clone $patients)->count()),
            'byGender' => $this->privacy->breakdown((clone $patients)->groupBy('administrative_gender')->selectRaw('administrative_gender as key, count(*) as total')->get()),
            'byAgeBand' => $this->privacy->breakdown($bands),
            'activeConditions' => $this->privacy->breakdown($conditions),
        ];
    }
}
