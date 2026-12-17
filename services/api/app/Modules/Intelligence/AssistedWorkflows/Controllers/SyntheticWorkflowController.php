<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedWorkflows\Controllers;

use App\Modules\Governance\AIGovernance\Controllers\AiGovernanceController;
use App\Modules\Intelligence\Assistance\Services\FictionalExamples;
use App\Modules\Intelligence\AssistedWorkflows\Services\SyntheticRunner;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class SyntheticWorkflowController
{
    public function __construct(private AiGovernanceController $governance, private FictionalExamples $examples, private SyntheticRunner $runner, private AuditService $audit) {}

    private function visible(Request $request)
    {
        $this->governance->authorize($request);
        abort_unless(config('intelligence.enabled'), 503);

        return DB::table('ai_workflows as w')->join('ai_settings as s', 's.approved_review_id', '=', 'w.approved_review_id')
            ->where('w.audience', 'admin')->where('s.enabled', true)->where('w.owner_id', $request->user()->id)->where('w.expires_at', '>', now())
            ->orderByDesc('w.created_at')->select('w.id', 'w.workflow_key', 'w.fixture', 'w.created_at');
    }

    public function index(Request $request): JsonResponse
    {
        if ($request->has('workspace_id')) {
            return $this->examples->index($request, 'workflows');
        }

        return response()->json($this->visible($request)->limit(25)->get());
    }

    public function show(Request $request, string $id): JsonResponse
    {
        if ($request->has('workspace_id')) {
            return $this->examples->show($request, 'workflows');
        }

        $row = $this->visible($request)->where('w.id', $id)->addSelect('w.definition')->firstOrFail();

        return response()->json(json_decode($row->definition, true));
    }

    public function run(Request $request): JsonResponse
    {
        if ($request->has('workspace_id')) {
            return $this->examples->create($request, 'workflows');
        }

        $this->governance->authorize($request);
        abort_unless(config('intelligence.enabled'), 503);
        $in = $request->validate(['task' => ['required', Rule::in(array_keys(SyntheticRunner::PATHS))], 'fixture' => 'required|in:complete,incomplete,conflict,untrusted', 'workflow_id' => 'nullable|uuid']);
        abort_if(array_diff(array_keys($request->all()), array_keys($in)) !== [], 422);
        $task = $in['task'];
        $key = $task === 'explain_report' ? 'assistant' : $task;
        $setting = DB::table('ai_settings')->where('enabled', true)->where('task_type', $key)->first();
        abort_unless($setting && $setting->approved_review_id, 403);
        $payload = ['purpose' => 'synthetic_review', 'fixture' => $in['fixture'], 'field' => $in['fixture'] === 'incomplete' ? 'Review date' : 'Sample label'];
        if ($task === 'evaluation') {
            $payload = ['fixture' => 'synthetic-source-check'];
        }
        if ($task === 'executions') {
            $previous = $this->visible($request)->where('w.id', $in['workflow_id'] ?? null)->whereIn('w.workflow_key', ['workflows', 'agents'])->addSelect('w.definition')->firstOrFail();
            $in['fixture'] = $previous->fixture;
            $execution = json_decode($previous->definition, true)['execution_id'] ?? null;
            abort_unless(Str::isUuid($execution), 422);
            $payload = ['purpose' => 'synthetic_review', 'execution_id' => $execution];
        }
        $result = $this->runner->execute($task, $payload, $setting);
        $id = $result['id'];

        return DB::transaction(function () use ($setting, $task, $id, $request, $result, $in) {
            $this->governance->authorize($request);
            abort_unless(DB::table('ai_settings')->where('id', $setting->id)->where('enabled', true)->where('version', $setting->version)->lockForUpdate()->first(), 409);
            if ($task === 'executions') {
                $this->visible($request)->where('w.id', $in['workflow_id'])->lockForUpdate()->firstOrFail();
            }
            DB::table('ai_workflows')->insert(['id' => $id, 'owner_id' => $request->user()->id, 'workflow_key' => $task, 'fixture' => $in['fixture'], 'approved_review_id' => $setting->approved_review_id, 'definition' => json_encode($result, JSON_THROW_ON_ERROR), 'created_at' => now(), 'updated_at' => now(), 'expires_at' => now()->addMinutes(10)]);
            $this->audit->record($request, 'ai.workflow.run', 'ai_workflow', $id);

            return $this->show($request, $id)->setStatusCode(201);
        });
    }
}
