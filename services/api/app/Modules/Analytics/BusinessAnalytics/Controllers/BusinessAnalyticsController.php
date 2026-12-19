<?php

declare(strict_types=1);

namespace App\Modules\Analytics\BusinessAnalytics\Controllers;

use App\Modules\Analytics\Dashboards\Services\MetricsService;
use App\Modules\Analytics\BusinessAnalytics\Policies\BusinessAnalyticsPolicy;
use App\Modules\Analytics\BusinessAnalytics\Queries\BusinessAnalyticsQuery;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The business figures of each workspace the person may read; `{id}` is a workspace. */
final class BusinessAnalyticsController
{
    public function __construct(private BusinessAnalyticsPolicy $policy, private BusinessAnalyticsQuery $query, private MetricsService $metrics) {}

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
