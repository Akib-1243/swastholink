<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Policies;

use App\Modules\HealthcareNetwork\PatientConnections\Enums\ConnectionStatus;
use App\Modules\HealthcareNetwork\PatientConnections\Models\Connection;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Messaging\Enums\ParticipantStatus;
use App\Modules\SharedServices\Messaging\Models\MessageParticipant;
use App\Modules\SharedServices\Messaging\Models\MessageThread;
use Illuminate\Support\Collection as SupportCollection;

/** Writing needs an accepted connection. Consent is not needed, because a message opens no record. */
final class MessageThreadPolicy
{
    public function __construct(private ProviderAccess $providers) {}

    /** The patient is connected with the workspace, or with this professional. */
    public function connected(string $patientId, string $workspaceId, string $professionalId): bool
    {
        return Connection::query()->where('patient_id', $patientId)->where('status', ConnectionStatus::Accepted)
            ->where(fn ($q) => $q->where('workspace_id', $workspaceId)->orWhere('professional_id', $professionalId))->exists();
    }

    /** The user as a verified professional of this workspace today. */
    public function staff(User $user, string $workspaceId): ?Professional
    {
        return in_array($workspaceId, $this->providers->workspaceIds($user), true) ? $this->providers->professional($user) : null;
    }

    /**
     * The professionals who still read the conversation and may still answer it.
     *
     * @return SupportCollection<int, User>
     */
    public function reachableStaff(MessageThread $thread): SupportCollection
    {
        return $thread->participants()->with('user')->where('status', ParticipantStatus::Active)->where('user_id', '!=', $thread->patient->user_id)->get()
            ->map(fn (MessageParticipant $participant): User => $participant->user)
            ->filter(function (User $user) use ($thread): bool {
                $professional = $this->staff($user, $thread->workspace_id);

                return $professional !== null && $this->connected($thread->patient_id, $thread->workspace_id, $professional->id);
            })->values();
    }
}
