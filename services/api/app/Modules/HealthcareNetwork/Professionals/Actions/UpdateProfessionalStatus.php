<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Actions;

use App\Modules\HealthcareNetwork\Professionals\Enums\ProfessionalStatus;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;

/** Publishes a profile while it has a valid credential and withdraws it when the last one is gone. */
final class UpdateProfessionalStatus
{
    public function handle(Professional $professional): void
    {
        // A suspension is a platform decision; credentials alone never lift it.
        if ($professional->publication_status === ProfessionalStatus::Suspended->value) {
            return;
        }
        if ($professional->credentials()->valid()->exists()) {
            $professional->update(['publication_status' => ProfessionalStatus::Published->value]);
        } elseif ($professional->publication_status === ProfessionalStatus::Published->value) {
            $professional->update(['publication_status' => ProfessionalStatus::Draft->value]);
        }
    }
}
