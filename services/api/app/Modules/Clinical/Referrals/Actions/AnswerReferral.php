<?php

declare(strict_types=1);

namespace App\Modules\Clinical\Referrals\Actions;

use App\Modules\Clinical\PatientRecords\Models\ClinicalEntry;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Clinical\Referrals\Enums\ReferralStatus;
use App\Modules\Clinical\Referrals\Models\Referral;
use App\Modules\Clinical\Referrals\Policies\ReferralPolicy;
use App\Modules\Clinical\Referrals\Requests\ChangeReferralStatusRequest;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** The recipient accepts or declines. Call inside a transaction. */
final class AnswerReferral
{
    public function __construct(private ReferralPolicy $policy) {}

    public function handle(ChangeReferralStatusRequest $request, ClinicalEntry $referral, ReferralStatus $answer): void
    {
        /** @var Referral $referral */
        /** @var User $actor */
        $actor = $request->user();
        abort_unless($this->policy->answer($actor, $referral), 403, 'Only the provider this referral was sent to can answer it.');
        $record = PatientRecord::query()->whereKey($referral->record_id)->lockForUpdate()->sole();
        $referral->refresh();
        abort_unless($referral->status === ReferralStatus::Sent, 409, 'This referral has already been answered or cancelled.');

        $changes = ['status' => $answer, 'answered_at' => now()];
        $appointmentId = $request->validated('appointmentId');
        if (is_string($appointmentId)) {
            $this->checkAppointment($appointmentId, $record, $referral);
            $changes['appointment_id'] = $appointmentId;
        }
        $referral->changeAtVersion($request->integer('version'), $changes);
    }

    private function checkAppointment(string $appointmentId, PatientRecord $record, Referral $referral): void
    {
        $fits = DB::table('appointments')->where('id', $appointmentId)->where('status', '!=', 'cancelled')->where('patient_id', $record->patient_id)
            ->where(fn ($q) => $q->where('workspace_id', $referral->recipient_workspace_id)
                ->orWhere('professional_id', $referral->recipient_professional_id))->exists();
        if (! $fits) {
            throw ValidationException::withMessages(['appointmentId' => ['This appointment is not for this patient and provider.']]);
        }
    }
}
