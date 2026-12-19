<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Dashboards\Services;

use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * What the workspace analytics share: the date window, and answering a list
 * of workspaces or one workspace with a summary built for each.
 */
final class MetricsService
{
    /**
     * The window asked for, by Dhaka date; the last 30 days when none is given.
     *
     * @return array{from: CarbonImmutable, to: CarbonImmutable}
     */
    public function window(Request $request): array
    {
        $data = $request->validate([
            'from' => ['sometimes', 'date_format:Y-m-d'],
            'to' => ['sometimes', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);
        $to = CarbonImmutable::parse($data['to'] ?? now('Asia/Dhaka')->toDateString(), 'Asia/Dhaka')->addDay()->startOfDay();
        $from = CarbonImmutable::parse($data['from'] ?? $to->subDays(30)->toDateString(), 'Asia/Dhaka')->startOfDay();
        abort_if($from->diffInDays($to) > 366, 422, 'Ask for at most one year at a time.');

        return ['from' => $from->utc(), 'to' => $to->utc()];
    }

    /**
     * One page of the given workspaces, each with its summary.
     *
     * @param  list<string>  $workspaceIds
     * @param  Closure(string, CarbonImmutable, CarbonImmutable): array<string, mixed>  $summary
     */
    public function list(Request $request, array $workspaceIds, Closure $summary): JsonResponse
    {
        ['from' => $from, 'to' => $to] = $this->window($request);
        $page = DB::table('workspaces')->whereIn('id', $workspaceIds)->orderBy('name')->orderBy('id')
            ->paginate(min(max($request->integer('perPage', 20), 1), 50), ['id', 'name']);

        return response()->json([
            'data' => collect($page->items())->map(fn (object $workspace): array => $this->row($workspace, $from, $to, $summary))->all(),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total(),
                'from' => $from->toIso8601ZuluString(), 'to' => $to->toIso8601ZuluString()],
        ]);
    }

    /**
     * @param  list<string>  $workspaceIds
     * @param  Closure(string, CarbonImmutable, CarbonImmutable): array<string, mixed>  $summary
     */
    public function one(Request $request, array $workspaceIds, string $workspaceId, Closure $summary): JsonResponse
    {
        abort_unless(in_array($workspaceId, $workspaceIds, true), 404);
        ['from' => $from, 'to' => $to] = $this->window($request);
        $workspace = DB::table('workspaces')->where('id', $workspaceId)->first(['id', 'name']);
        abort_if($workspace === null, 404);

        return response()->json($this->row($workspace, $from, $to, $summary));
    }

    /**
     * @param  Closure(string, CarbonImmutable, CarbonImmutable): array<string, mixed>  $summary
     * @return array<string, mixed>
     */
    private function row(object $workspace, CarbonImmutable $from, CarbonImmutable $to, Closure $summary): array
    {
        return ['id' => $workspace->id, 'workspaceName' => $workspace->name,
            'from' => $from->toIso8601ZuluString(), 'to' => $to->toIso8601ZuluString(), ...$summary($workspace->id, $from, $to)];
    }
}
