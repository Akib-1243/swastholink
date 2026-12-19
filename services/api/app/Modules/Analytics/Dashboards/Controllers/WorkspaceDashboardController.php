<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Dashboards\Controllers;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\Clinical\Encounters\Models\Encounter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class WorkspaceDashboardController
{
    public function __invoke(Request $request, ProviderCare $care): JsonResponse
    {
        $day = now('Asia/Dhaka')->startOfDay()->utc();
        $user = $request->user();
        $records = $care->consents->readable($user, $care->workspace)->current()->select('patient_records.id');
        $care->log($care->workspace);
        // Both joined tables have starts_at, so the effective time is spelled out.
        $at = ProviderCare::EFFECTIVE_STARTS_AT;

        return response()->json([
            'patients' => $care->patients->visibleTo($user, $care->workspace)->count(),
            'today' => $care->professional === null ? null : $care->appointments()->whereRaw("$at >= ?", [$day])
                ->whereRaw("$at < ?", [$day->copy()->addDay()])->where('appointments.status', '!=', 'cancelled')->count(),
            'pending' => $care->professional === null ? null : $care->appointments()->whereIn('appointments.status', ['pending', 'requested'])->whereRaw("$at >= ?", [now()])->count(),
            'completed' => Encounter::query()->whereIn('record_id', $records)->whereNotNull('ended_at')->count(),
        ]);
    }
}
