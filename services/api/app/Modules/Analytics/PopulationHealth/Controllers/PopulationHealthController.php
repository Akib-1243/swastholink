<?php

declare(strict_types=1);

namespace App\Modules\Analytics\PopulationHealth\Controllers;

use App\Modules\Analytics\Dashboards\Services\MetricsService;
use App\Modules\Analytics\PopulationHealth\Policies\PopulationHealthPolicy;
use App\Modules\Analytics\PopulationHealth\Queries\PopulationHealthQuery;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The population figures of each workspace the person may read; `{id}` is a workspace. */
final class PopulationHealthController
{
    public function __construct(private PopulationHealthPolicy $policy, private PopulationHealthQuery $query, private MetricsService $metrics) {}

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
