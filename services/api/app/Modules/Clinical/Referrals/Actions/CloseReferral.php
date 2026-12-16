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

/** Completes or cancels a referral. Call inside a transaction. */
final class CloseReferral
{
    public function __construct(private ReferralPolicy $policy) {}

    /** The recipient completes it. For a recipient outside SwasthoLink, the sender does. */
    public function complete(ChangeReferralStatusRequest $request, ClinicalEntry $referral): void
    {
        /** @var Referral $referral */
        /** @var User $actor */
        $actor = $request->user();
        $record = PatientRecord::query()->whereKey($referral->record_id)->lockForUpdate()->sole();
        $referral->refresh();
        $outside = $referral->isOutside();
        abort_unless($outside ? $this->policy->send($actor, $record) : $this->policy->answer($actor, $referral), 403, 'You cannot complete this referral.');
        abort_unless($referral->status === ($outside ? ReferralStatus::Sent : ReferralStatus::Accepted), 409, 'This referral cannot be completed now.');

        $referral->changeAtVersion($request->integer('version'), ['status' => ReferralStatus::Completed]);
    }

    /** Only the workspace that sent it. */
    public function cancel(ChangeReferralStatusRequest $request, ClinicalEntry $referral): void
    {
        /** @var Referral $referral */
        /** @var User $actor */
        $actor = $request->user();
        $record = PatientRecord::query()->whereKey($referral->record_id)->lockForUpdate()->sole();
        $referral->refresh();
        abort_unless($this->policy->send($actor, $record), 403, 'Only the workspace that sent this referral can cancel it.');
        abort_unless(in_array($referral->status, [ReferralStatus::Sent, ReferralStatus::Accepted], true), 409, 'This referral is already over.');

        $referral->changeAtVersion($request->integer('version'), ['status' => ReferralStatus::Cancelled]);
    }
}
