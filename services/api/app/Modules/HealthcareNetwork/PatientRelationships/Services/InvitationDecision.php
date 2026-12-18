<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientRelationships\Services;

use App\Modules\PersonalHealth\FamilyHealth\Models\PatientDelegate;

/**
 * The outcome of an answer to an invitation.
 *
 * `recorded` says whether this request was the one that applied the decision.
 * A retry of a decision that was already recorded reports `recorded: false`, so
 * the caller writes the audit event once rather than once per attempt.
 */
final readonly class InvitationDecision
{
    public function __construct(
        public PatientDelegate $invitation,
        public bool $recorded,
    ) {}
}
