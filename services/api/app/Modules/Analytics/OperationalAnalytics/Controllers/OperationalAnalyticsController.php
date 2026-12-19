<?php

declare(strict_types=1);

namespace App\Modules\Analytics\OperationalAnalytics\Controllers;

use App\Modules\Analytics\Dashboards\Services\MetricsService;
use App\Modules\Analytics\OperationalAnalytics\Policies\OperationalAnalyticsPolicy;
use App\Modules\Analytics\OperationalAnalytics\Queries\OperationalAnalyticsQuery;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The operational figures of each workspace the person may read; `{id}` is a workspace. */
final class OperationalAnalyticsController
{
    public function __construct(private OperationalAnalyticsPolicy $policy, private OperationalAnalyticsQuery $query, private MetricsService $metrics) {}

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
