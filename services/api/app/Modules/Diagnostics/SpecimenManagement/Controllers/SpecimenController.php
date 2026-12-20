<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\SpecimenManagement\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\Diagnostics\DiagnosticOrders\Controllers\DiagnosticWorkController;
use App\Modules\Diagnostics\DiagnosticOrders\Services\DiagnosticOrderAccess;
use App\Modules\Diagnostics\SpecimenManagement\Actions\CreateSpecimen;
use App\Modules\Diagnostics\SpecimenManagement\Enums\SpecimenStatus;
use App\Modules\Diagnostics\SpecimenManagement\Models\Specimen;
use App\Modules\Diagnostics\SpecimenManagement\Models\SpecimenEvent;
use App\Modules\Diagnostics\SpecimenManagement\Queries\SpecimenQuery;
use App\Modules\Diagnostics\SpecimenManagement\Requests\CollectSpecimenRequest;
use App\Modules\Diagnostics\SpecimenManagement\Requests\RejectSpecimenRequest;
use App\Modules\Diagnostics\SpecimenManagement\Requests\StoreSpecimenRequest;
use App\Modules\Diagnostics\SpecimenManagement\Resources\SpecimenResource;
use App\Modules\Diagnostics\SpecimenManagement\Services\SpecimenEventService;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Timestamp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class SpecimenController extends DiagnosticWorkController
{
    public function __construct(SpecimenQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit, DiagnosticOrderAccess $orders, private SpecimenEventService $events)
    {
        parent::__construct($records, $access, $change, $audit, $orders);
    }

    public function store(StoreSpecimenRequest $request, CreateSpecimen $create): JsonResponse
    {
        $specimen = $create->handle($request, $this->user($request));
        $this->events->record($specimen, SpecimenEvent::CREATED, null, $specimen->status->value, $this->user($request));

        return $this->created($request, $specimen);
    }

    public function collect(CollectSpecimenRequest $request, string $id): JsonResponse
    {
        $specimen = $this->specimen($request, $id);
        $from = $specimen->status->value;
        $response = $this->advance($request, $specimen, SpecimenStatus::Collected, fn (): array => [
            // A clock that runs a little ahead must not put the collection after the arrival.
            'collected_at' => min(Timestamp::from($request, 'collectedAt') ?? now(), now()),
            'collected_by' => $this->user($request)->id,
        ]);
        $this->events->record($specimen->refresh(), SpecimenEvent::COLLECTED, $from, $specimen->status->value, $this->user($request));

        return $response;
    }

    public function receive(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        $specimen = $this->specimen($request, $id);
        $from = $specimen->status->value;
        $response = $this->advance($request, $specimen, SpecimenStatus::Received, fn (): array => ['received_at' => now()]);
        $this->events->record($specimen->refresh(), SpecimenEvent::RECEIVED, $from, $specimen->status->value, $this->user($request));

        return $response;
    }

    public function reject(RejectSpecimenRequest $request, string $id): JsonResponse
    {
        $specimen = $this->specimen($request, $id);
        $from = $specimen->status->value;
        $response = $this->move($request, $specimen, SpecimenStatus::Rejected,
            fn (): array => ['rejected_reason_code' => $request->validated('reasonCode')]);
        $this->events->record($specimen->refresh(), SpecimenEvent::REJECTED, $from, $specimen->status->value, $this->user($request), (string) $request->validated('reasonCode'));

        return $response;
    }

    public function discard(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        $specimen = $this->specimen($request, $id);
        $from = $specimen->status->value;
        $response = $this->move($request, $specimen, SpecimenStatus::Discarded);
        $this->events->record($specimen->refresh(), SpecimenEvent::DISCARDED, $from, $specimen->status->value, $this->user($request));

        return $response;
    }

    /** The event chain of one specimen, oldest first (gap G-18). */
    public function events(Request $request, string $id): JsonResponse
    {
        $specimen = $this->specimen($request, $id);
        $rows = $this->events->forSpecimen($specimen->id)->map(fn (SpecimenEvent $event): array => [
            'id' => $event->id,
            'specimenId' => $event->specimen_id,
            'eventType' => $event->event_type,
            'fromStatus' => $event->from_status,
            'toStatus' => $event->to_status,
            'note' => $event->note,
            'actorId' => $event->actor_id,
            'sequence' => $event->sequence,
            'occurredAt' => $event->occurred_at?->toIso8601ZuluString(),
        ])->all();

        return response()->json(['data' => $rows]);
    }

    /** Accession search: specimens the caller may read whose accession number contains the term (gap G-18). */
    public function search(Request $request, SpecimenQuery $records): JsonResponse
    {
        $term = trim((string) $request->validate(['accession' => ['required', 'string', 'min:2', 'max:64']])['accession']);
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term);
        $rows = $records->visibleTo($this->user($request))
            ->where('specimens.accession_number', 'like', '%'.$escaped.'%')
            ->orderByDesc('specimens.created_at')->orderBy('specimens.id')->limit(20)->get();

        return response()->json(['data' => $rows->map(fn (Specimen $specimen): array => (new SpecimenResource($specimen))->resolve($request))->all()]);
    }

    protected function resource(): string
    {
        return SpecimenResource::class;
    }

    private function specimen(Request $request, string $id): Specimen
    {
        /** @var Specimen */
        return $this->find($request, $id);
    }
}
