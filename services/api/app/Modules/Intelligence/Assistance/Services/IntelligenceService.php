<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Services;

use App\Modules\Intelligence\Assistance\Contracts\IntelligenceGateway;
use App\Modules\Intelligence\Assistance\DTOs\IntelligenceRequestData;
use App\Modules\Intelligence\Assistance\Enums\IntelligenceRequestStatus;
use App\Modules\Intelligence\Assistance\Events\IntelligenceRequestSubmitted;
use App\Modules\Intelligence\Assistance\Models\IntelligenceRequest;
use App\Modules\Intelligence\Assistance\Policies\IntelligenceRequestPolicy;
use App\Modules\Intelligence\AssistedWorkflows\Services\SyntheticRunner;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Bounded facade over the private AI service for the document-bound tasks.
 *
 * It answers health, lists the synthetic task catalogue, builds the payload
 * for a task and records a queued request row. It never calls a live model.
 */
final class IntelligenceService
{
    public function __construct(
        private IntelligenceGateway $gateway,
        private IntelligenceRequestPolicy $policy,
        private AuditService $audit,
    ) {}

    public function health(): bool
    {
        return $this->gateway->health();
    }

    public function available(): bool
    {
        return (bool) config('intelligence.enabled') && $this->health();
    }

    /**
     * @return list<array{task: string, path: string, model: string}>
     */
    public function catalogue(): array
    {
        $tasks = [];
        foreach (SyntheticRunner::PATHS as $task => $path) {
            $tasks[] = ['task' => $task, 'path' => '/v1'.$path, 'model' => SyntheticRunner::modelFor($task)];
        }

        return $tasks;
    }

    /**
     * @return array{path: string, model: string, payload: array<string, string>}
     */
    public function prepare(IntelligenceRequestData $data): array
    {
        if (! isset(SyntheticRunner::PATHS[$data->taskType])) {
            throw new InvalidArgumentException('The task has no synthetic path.');
        }

        return [
            'path' => '/v1'.SyntheticRunner::PATHS[$data->taskType],
            'model' => SyntheticRunner::modelFor($data->taskType),
            'payload' => $data->toPayload(),
        ];
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function submit(Request $request, array $input): IntelligenceRequest
    {
        /** @var User $actor */
        $actor = $request->user();
        abort_unless($this->policy->submit($actor), 403);
        abort_unless(config('intelligence.enabled'), 503);
        $data = IntelligenceRequestData::fromArray($input);
        $document = $input['document_id'] ?? null;
        $version = $input['document_version'] ?? null;
        abort_unless(is_string($document) && Str::isUuid($document), 422);
        abort_unless(is_int($version) && $version >= 1, 422);
        $patientId = $actor->patient()->where('status', 'active')->value('id');
        abort_unless(is_string($patientId), 422);

        return DB::transaction(function () use ($request, $actor, $data, $document, $version, $patientId): IntelligenceRequest {
            abort_unless(DB::table('documents')->where('id', $document)->exists(), 422);
            /** @var IntelligenceRequest $row */
            $row = IntelligenceRequest::query()->create([
                'requester_id' => $actor->id,
                'patient_id' => $patientId,
                'document_id' => $document,
                'document_version' => $version,
                'task_type' => $data->taskType,
                'mode' => 'synthetic',
                'status' => IntelligenceRequestStatus::Queued->value,
                'model_key' => SyntheticRunner::modelFor($data->taskType),
                'correlation_id' => (string) Str::uuid(),
                'finished_at' => now(),
            ]);
            $this->audit->record($request, 'ai.request.submit', 'ai_request', $row->id);
            IntelligenceRequestSubmitted::dispatch($row->id, $data->taskType);

            return $row;
        });
    }
}
