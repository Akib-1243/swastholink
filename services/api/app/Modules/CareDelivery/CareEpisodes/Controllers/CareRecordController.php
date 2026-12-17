<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEpisodes\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CareEpisodes\Queries\CareRecordQuery;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Validation\Rule;

/** List, read and status changes work the same for every care record. Each module adds its own steps. */
abstract class CareRecordController
{
    /**
     * @param  CareRecordQuery<covariant CareRecord>  $records
     */
    public function __construct(
        protected CareRecordQuery $records,
        protected CareAccess $access,
        protected ChangeCareStatus $change,
        protected AuditService $audit,
    ) {}

    /**
     * @return class-string<JsonResource>
     */
    abstract protected function resource(): string;

    public function index(Request $request): JsonResponse
    {
        $user = $this->user($request);
        $model = $this->records->visibleTo($user)->getModel();
        $status = $model->getCasts()['status'] ?? null;
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'patientId' => ['sometimes', 'nullable', 'uuid'],
            'episodeId' => ['prohibited'],
            'prescriptionId' => ['prohibited'],
            ...array_fill_keys($this->records->linkNames($model), ['sometimes', 'nullable', 'uuid']),
            'status' => $status === null ? ['prohibited'] : ['sometimes', 'nullable', Rule::enum($status)],
        ]);
        $page = $this->records->paginate($user, $filters, Page::size($request));
        foreach ($page->items() as $record) {
            $this->logRead($request, $record);
        }

        return Page::response($request, $page, $this->resource());
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);
        $this->logRead($request, $record);

        return $this->respond($request, $record);
    }

    protected function find(Request $request, string $id): CareRecord
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    /** Who may take this step. A module with another rule replaces it. */
    protected function authorizeStep(User $user, CareRecord $record, CareStatus $next): void
    {
        $this->access->authorizeWrite($user, $record->patientId(), $record->workspaceId());
    }

    /**
     * @param  (Closure(): array<string, mixed>)|null  $changes
     */
    protected function move(ChangeCareStatusRequest $request, CareRecord $record, CareStatus $next, ?Closure $changes = null): JsonResponse
    {
        $this->authorizeStep($this->user($request), $record, $next);
        $this->change->handle($record, $request->integer('version'), $next, $changes);
        $this->logWrite($request, $record);

        return $this->respond($request, $record);
    }

    protected function created(Request $request, CareRecord $record): JsonResponse
    {
        $this->logWrite($request, $record);

        return $this->respond($request, $record->refresh(), 201);
    }

    protected function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    protected function logRead(Request $request, CareRecord $record): void
    {
        $this->audit->record($request, 'clinical.care.read', 'care_operation', $record->id, workspaceId: $record->workspaceId());
    }

    protected function logWrite(Request $request, CareRecord $record): void
    {
        $this->audit->record($request, 'clinical.care.write', 'care_operation', $record->id, workspaceId: $record->workspaceId());
    }

    protected function respond(Request $request, CareRecord $record, int $status = 200): JsonResponse
    {
        $resource = $this->resource();

        return response()->json((new $resource($record))->resolve($request), $status);
    }
}
