<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Telehealth\Actions;

use App\Modules\CareDelivery\Telehealth\Enums\TelehealthSessionStatus;
use App\Modules\CareDelivery\Telehealth\Models\TelehealthSession;
use App\Modules\CareDelivery\Telehealth\Policies\TelehealthSessionPolicy;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;

/**
 * The patient of the consultation, or a clinician who may write it, joins the
 * call. The first person to join makes a scheduled session live. The room
 * reference is given only here, to someone allowed in, and never listed.
 * Call inside a transaction.
 */
final class JoinTelehealthSession
{
    public function __construct(private TelehealthSessionPolicy $policy) {}

    /**
     * @return array{session: TelehealthSession, roomRef: string}
     */
    public function handle(User $actor, TelehealthSession $session): array
    {
        $session = TelehealthSession::query()->whereKey($session->id)->lockForUpdate()->firstOrFail();
        $consultation = $session->consultation;
        abort_unless($consultation->patientId() === $this->patientIdOf($actor) || $this->policy->manage($actor, $consultation), 403, 'You may not join this call.');
        abort_if(in_array($session->status, [TelehealthSessionStatus::Ended, TelehealthSessionStatus::Failed], true), 409, 'This call has ended.');
        if ($session->status === TelehealthSessionStatus::Scheduled) {
            $session->step($session->version, TelehealthSessionStatus::Live);
        }

        return ['session' => $session->refresh(), 'roomRef' => (string) $session->provider_session_ref_encrypted];
    }

    private function patientIdOf(User $actor): ?string
    {
        return Patient::query()
            ->where('user_id', $actor->id)->where('status', 'active')->value('id');
    }
}
