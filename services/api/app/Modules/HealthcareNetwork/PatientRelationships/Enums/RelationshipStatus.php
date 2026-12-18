<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\PatientRelationships\Enums;

/**
 * Where a patient relationship stands.
 *
 * `Legacy` is not stored. It is what a row that predates the invitation
 * lifecycle reads as, because its status is null. Such a row was never sent
 * to anybody and was never accepted, so it cannot be answered.
 */
enum RelationshipStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Declined = 'declined';
    case Expired = 'expired';
    case Revoked = 'revoked';
    case Legacy = 'legacy';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Awaiting an answer',
            self::Accepted => 'Accepted',
            self::Declined => 'Declined',
            self::Expired => 'Expired',
            self::Revoked => 'Withdrawn',
            self::Legacy => 'Recorded before invitations existed',
        };
    }

    /** Whether the invitee may still answer this invitation. */
    public function isAnswerable(): bool
    {
        return $this === self::Pending;
    }
}
