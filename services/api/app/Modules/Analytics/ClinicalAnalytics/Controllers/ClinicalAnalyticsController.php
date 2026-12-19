<?php

declare(strict_types=1);

namespace App\Modules\Analytics\ClinicalAnalytics\Controllers;

use App\Modules\Analytics\Dashboards\Services\MetricsService;
use App\Modules\Analytics\ClinicalAnalytics\Policies\ClinicalAnalyticsPolicy;
use App\Modules\Analytics\ClinicalAnalytics\Queries\ClinicalAnalyticsQuery;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The clinical figures of each workspace the person may read; `{id}` is a workspace. */
final class ClinicalAnalyticsController
{
    public function __construct(private ClinicalAnalyticsPolicy $policy, private ClinicalAnalyticsQuery $query, private MetricsService $metrics) {}

    public function index(Request $request): JsonResponse
    {
        return $this->metrics->list($request, $this->policy->workspaceIds($this->user($request)), $this->query->summary(...));
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->metrics->one($request, $this->policy->workspaceIds($this->user($request)), $id, $this->query->summary(...));
    }

    private function user(Request $request): User
    {
        /** @var User */
        return $request->user();
    }
}
