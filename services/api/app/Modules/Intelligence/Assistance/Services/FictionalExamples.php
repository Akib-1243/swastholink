<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Services;

use App\Modules\Intelligence\AssistedWorkflows\Services\SyntheticRunner;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class FictionalExamples
{
    public function __construct(private SyntheticRunner $runner, private AuditService $audit) {}

    private function scope(Request $request): string
    {
        abort_unless(app()->environment(['testing', 'local']), 404);
        abort_unless(config('intelligence.enabled'), 503);
        $user = $request->user();
        abort_unless($user->hasVerifiedEmail(), 403);
        $workspace = $request->validate(['workspace_id' => 'sometimes|required|uuid'])['workspace_id'] ?? null;
        if (! $workspace) {
            abort_unless($user->patient()->where('status', 'active')->exists(), 403);

            return 'patient';
        }
        abort_unless($user->professional()->whereHas('credentials', fn ($q) => $q->valid())->exists()
        && $user->memberships()->eligible()->where('workspace_id', $workspace)->whereHas('roles', fn ($q) => $q->where('code', 'clinician')->where('scope', 'workspace'))->exists(), 403);

        return $workspace;
    }

    private function rows(Request $request, string $kind): Builder
    {
        $scope = $this->scope($request);
        abort_if($scope === 'patient' && in_array($kind, ['clinical_intelligence', 'workflows'], true), 403);
        $rows = DB::table('ai_workflows as w')->join('ai_settings as s', 's.approved_review_id', '=', 'w.approved_review_id')
            ->where('s.enabled', true)->where('w.owner_id', $request->user()->id)->where('w.audience', $scope)
            ->where('w.expires_at', '>', now())->orderByDesc('w.created_at')->orderByDesc('w.id')
            ->select('w.id', 'w.workflow_key', 'w.fixture', 'w.created_at', 'w.conversation_id', 'w.feedback');

        return match ($kind) {
            'clinical_intelligence', 'workflows', 'knowledge' => $rows->where('w.workflow_key', $kind),
            'assistant' => $rows->whereNotNull('w.conversation_id'),
            'feedback' => $rows->whereNotNull('w.feedback'),
            'usage' => $rows,
            default => abort(404),
        };
    }

    public function index(Request $request, string $kind): JsonResponse
    {
        return response()->json($this->rows($request, $kind)->limit(25)->get());
    }

    public function show(Request $request, string $kind): JsonResponse
    {
        $query = $this->rows($request, $kind)->where('w.id', $request->route('id'));
        if (in_array($kind, ['usage', 'feedback'], true)) {
            return response()->json($query->firstOrFail());
        }
        $row = $query->addSelect('w.definition')->firstOrFail();

        return response()->json(json_decode($row->definition, true, flags: JSON_THROW_ON_ERROR));
    }

    public function create(Request $request, string $task): JsonResponse
    {
        $scope = $this->scope($request);
        $standalone = in_array($task, ['knowledge', 'clinical_intelligence', 'workflows'], true);
        abort_if($scope === 'patient' && $standalone && $task !== 'knowledge', 403);
        $input = $request->validate(['fixture' => 'required|string|in:complete,incomplete,conflict,untrusted', 'conversation_id' => 'sometimes|required|uuid']);
        abort_if(array_diff(array_keys($request->all()), ['fixture', 'conversation_id', 'workspace_id']) !== [], 422);
        $thread = $input['conversation_id'] ?? null;
        if ($thread) {
            abort_if($standalone || $request->is('api/v1/intelligence/conversations'), 422);
            $this->rows($request, 'assistant')->where('w.id', $thread)->whereColumn('w.id', 'w.conversation_id')->where('w.fixture', $input['fixture'])->firstOrFail();
        }
        $key = $task === 'explain_report' ? 'assistant' : $task;
        $setting = DB::table('ai_settings')->where('enabled', true)->whereNotNull('approved_review_id')->where('task_type', $key)->first();
        abort_unless($setting, 403);
        $result = $this->runner->execute($task, ['purpose' => 'synthetic_review', 'fixture' => $input['fixture'], 'field' => $input['fixture'] === 'incomplete' ? 'Review date' : 'Sample label'], $setting);

        return DB::transaction(function () use ($request, $scope, $setting, $thread, $result, $task, $input, $standalone) {
            abort_unless($this->scope($request) === $scope, 403);
            DB::table('ai_settings')->where('id', $setting->id)->where('enabled', true)->where('version', $setting->version)->lockForUpdate()->firstOrFail();
            $expires = now()->addMinutes(10);
            if ($thread) {
                $expires = $this->rows($request, 'assistant')->where('w.id', $thread)->select('w.expires_at')->lockForUpdate()->value('w.expires_at') ?? abort(409);
            }
            $id = $result['id'];
            DB::table('ai_workflows')->insert(['id' => $id, 'owner_id' => $request->user()->id, 'audience' => $scope, 'workflow_key' => $task, 'approved_review_id' => $setting->approved_review_id, 'fixture' => $input['fixture'], 'definition' => json_encode($result, JSON_THROW_ON_ERROR), 'conversation_id' => $standalone ? null : ($thread ?? $id), 'created_at' => now(), 'updated_at' => now(), 'expires_at' => $expires]);
            $this->audit->record($request, 'ai.workflow.run', 'ai_workflow', $id);

            return response()->json($result, 201);
        });
    }

    public function feedback(Request $request): JsonResponse
    {
        $input = $request->validate(['id' => 'required|uuid', 'feedback' => 'required|string|in:helpful,incorrect,unclear']);
        abort_if(array_diff(array_keys($request->all()), ['workspace_id', 'id', 'feedback']) !== [], 422);

        return DB::transaction(function () use ($request, $input) {
            $row = $this->rows($request, 'usage')->where('w.id', $input['id'])->lockForUpdate()->firstOrFail();
            abort_if($row->feedback !== null, 409);
            DB::table('ai_workflows')->where('id', $row->id)->update(['feedback' => $input['feedback'], 'updated_at' => now()]);
            $this->audit->record($request, 'ai.feedback.create', 'ai_workflow', $row->id);
            $row->feedback = $input['feedback'];

            return response()->json($row, 201);
        });
    }
}
