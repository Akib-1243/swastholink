<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Telehealth\Controllers;

use App\Modules\CareDelivery\Consultations\Models\Consultation;
use App\Modules\CareDelivery\Telehealth\Enums\TelehealthSessionStatus;
use App\Modules\CareDelivery\Telehealth\Models\TelehealthSession;
use App\Modules\CareDelivery\Telehealth\Policies\TelehealthSessionPolicy;
use App\Modules\CareDelivery\Telehealth\Queries\TelehealthSessionQuery;
use App\Modules\CareDelivery\Telehealth\Requests\StoreTelehealthSessionRequest;
use App\Modules\CareDelivery\Telehealth\Resources\TelehealthSessionResource;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Owner-approved Telehealth session operations (SL-API-859, SL-API-860).
 */
final class TelehealthSessionController
{
    public function __construct(
        private TelehealthSessionQuery $sessions,
        private TelehealthSessionPolicy $policy,
        private ProviderAccess $providers,
        private AuditService $audit,
    ) {}

    public function store(StoreTelehealthSessionRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        $workspaceIds = $this->providers->workspaceIds($actor);
        abort_if($workspaceIds === [], 404);

        $consultation = Consultation::query()
            ->with('encounter.record')
            ->whereHas('encounter.record', fn (Builder $query): Builder => $query->whereIn('workspace_id', $workspaceIds))
            ->findOrFail($request->string('consultationId')->toString());

        abort_unless($this->policy->manage($actor, $consultation), 403, 'You may not start a telehealth session for this consultation.');

        $startsAt = $request->validated('startsAt');
        $session = TelehealthSession::query()->create([
            'consultation_id' => $consultation->id,
            'provider_key' => $request->string('providerKey')->toString(),
            'provider_session_ref_encrypted' => 'th_'.Str::uuid()->toString(),
            'starts_at' => is_string($startsAt) ? CarbonImmutable::parse($startsAt)->utc() : null,
            'recording_allowed' => false,
        ]);

        $this->audit->record(
            $request,
            AuditAction::TelehealthSessionCreate->value,
            'telehealth_session',
            $session->id,
            workspaceId: $consultation->workspaceId(),
        );

        return response()->json((new TelehealthSessionResource($session))->resolve($request), 201);
    }

    public function end(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $session = $this->sessions->visibleTo($actor)->findOrFail($id);

        abort_unless($this->policy->manage($actor, $session->consultation), 403, 'You may not end this telehealth session.');

        $session->step($request->integer('version'), TelehealthSessionStatus::Ended, function () use ($session): array {
            $now = now()->toImmutable();
            $endsAt = ($session->starts_at !== null && $session->starts_at->greaterThan($now))
                ? $session->starts_at
                : $now;

            return ['ends_at' => $endsAt];
        });

        $this->audit->record(
            $request,
            AuditAction::TelehealthSessionEnd->value,
            'telehealth_session',
            $session->id,
            workspaceId: $session->consultation->workspaceId(),
        );

        return response()->json((new TelehealthSessionResource($session))->resolve($request));
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }
}
