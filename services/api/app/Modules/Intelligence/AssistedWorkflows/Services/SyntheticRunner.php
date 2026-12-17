<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AssistedWorkflows\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

final class SyntheticRunner
{
    public const PATHS = ['assistant' => '/assistant/messages',
        'explain_report' => '/assistant/explain-report',
        'agents' => '/agents/runs',
        'clinical_intelligence' => '/clinical-intelligence/clinical-summary',
        'operational_intelligence' => '/operational-intelligence/summarize',
        'population_health' => '/population-health/aggregate-insights',
        'knowledge' => '/knowledge/search',
        'retrieval' => '/retrieval/search',
        'embeddings' => '/embeddings/embed',
        'documents' => '/documents/analyze',
        'summarization' => '/summarization/summarize',
        'classification' => '/classification/classify',
        'recommendations' => '/recommendations/suggest',
        'workflows' => '/workflows/runs',
        'executions' => '/executions/status',
        'safety' => '/safety/check',
        'evaluation' => '/evaluation/evaluate'];

    public static function modelFor(string $task): string
    {
        if ($task === 'extraction') {
            return 'tesseract.js-6.0.1-eng-ben-best-int';
        }
        $model = config('intelligence.verified_model');
        if ($model && in_array($task, ['assistant', 'explain_report', 'knowledge'], true)) {
            abort_unless(app()->environment(['local', 'testing']) && in_array($model, ['liquid/lfm-3-1.7b:free', 'nvidia/nemotron-3.5-super-vl:free', 'z-ai/glm-5.3:free'], true), 503);

            return $model;
        }

        return 'synthetic-v1';
    }

    public function execute(string $task, array $payload, object $setting): array
    {
        abort_unless($setting->model_key === self::modelFor($task) && $setting->policy_version === 'local-v1', 403);
        $execution = $payload['execution_id'] ?? null;
        $url = config('intelligence.url');
        $token = (string) config('intelligence.token');
        abort_unless($url === 'http://127.0.0.1:8001' && preg_match('/\A[!-~]{32,512}\z/', $token) && ! hash_equals($token, (string) config('intelligence.probe_token')), 503);
        $id = (string) Str::uuid();
        try {
            $response = Http::withToken($token)->acceptJson()->withoutRedirecting()->connectTimeout(2)->timeout(22)->withOptions(['proxy' => ''])->withHeader('X-Approved-Model', $setting->model_key)->withHeader('X-Request-ID', $id)->post($url.'/v1'.self::PATHS[$task], $payload);
        } catch (ConnectionException) {
            abort(503);
        }
        abort_unless($response->ok() && $response->header('X-Request-ID') === $id && strlen($response->body()) < 16000, 502);
        $out = $response->json();
        abort_unless(is_array($out) && ($out['mode'] ?? null) === 'synthetic', 502);
        if ($task === 'evaluation') {
            abort_unless(($out['result'] ?? null) === 'passed' && ($out['sources'] ?? null) === ['synthetic:alpha'], 502);
            $out = ['task' => $task, 'status' => 'supported', 'output' => 'Source verification passed.', 'source_refs' => $out['sources'], 'request_id' => $id, 'review_required' => true];
        }
        abort_unless(($out['task'] ?? null) === $task && ($out['request_id'] ?? null) === $id && ($out['review_required'] ?? null) === true && is_string($out['output'] ?? null) && in_array($out['status'] ?? null, ['supported', 'awaiting_review', 'conflict', 'missing', 'refused'], true) && is_array($out['source_refs'] ?? null), 502);
        abort_unless($task === 'evaluation' || ($out['model'] ?? null) === $setting->model_key || (($payload['fixture'] ?? null) === 'untrusted' && $out['status'] === 'refused' && ($out['model'] ?? null) === 'synthetic-v1'), 502);
        abort_unless(array_is_list($out['source_refs']) && count($out['source_refs']) <= 10 && mb_strlen($out['output']) <= 1200, 502);
        $runId = $out['execution_id'] ?? null;
        abort_unless(match ($task) {
            'agents', 'workflows' => is_string($runId) && Str::isUuid($runId),
            'executions' => $runId === $execution,
            default => $runId === null,
        }, 502);
        $vector = $out['vector'] ?? null;
        if ($task === 'embeddings' && $out['status'] === 'supported') {
            abort_unless(is_array($vector) && array_is_list($vector) && count($vector) === 8, 502);
            $norm = 0;
            foreach ($vector as $value) {
                abort_unless((is_int($value) || is_float($value)) && $value >= 0 && $value <= 1, 502);
                $norm += $value * $value;
            }
            abort_unless(abs($norm - 1) < 0.000001, 502);
        } else {
            abort_unless($vector === null, 502);
        }
        $fixture = $payload['fixture'] ?? null;
        $report = ['synthetic:report#L1', 'synthetic:report#L2'];
        if ($fixture !== 'incomplete') {
            $report[] = 'synthetic:report#L3';
        }
        $glossary = ['synthetic:glossary#L1', 'synthetic:glossary#L2', 'synthetic:glossary#L3'];
        $allowed = match ($task) {
            'evaluation' => ['synthetic:alpha'],
            'executions', 'safety' => [],
            'knowledge' => $glossary,
            'explain_report' => array_merge($report, $glossary),
            'population_health', 'operational_intelligence' => ['synthetic:queue'],
            default => $report,
        };
        if ($fixture === 'untrusted') {
            abort_unless($out['status'] === 'refused' && $out['source_refs'] === [], 502);
        }
        if ($out['status'] === 'supported' && $allowed !== []) {
            abort_if($out['source_refs'] === [], 502);
        }
        foreach ($out['source_refs'] as $ref) {
            abort_unless(in_array($ref, $allowed, true), 502);
        }

        return ['id' => $id, 'model' => $out['model'] ?? 'synthetic-v1', 'task' => $task, 'status' => $out['status'], 'output' => $out['output'], 'source_refs' => $out['source_refs'], 'execution_id' => $out['execution_id'] ?? null, 'vector' => $out['vector'] ?? null];

    }
}
