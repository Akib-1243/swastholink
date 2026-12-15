<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Actions;

use App\Modules\HealthcareNetwork\Professionals\Enums\ProfessionalStatus;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Verification\Services\VerificationService;

final class UpdateProfessionalProfile
{
    public function __construct(private VerificationService $verifications) {}

    /**
     * @param  array{publicName?: string, professionCode?: string, specialtyIds?: list<string>}  $data
     */
    public function handle(Professional $professional, int $version, array $data): void
    {
        $professional->changeAtVersion($version, [
            'public_name' => trim($data['publicName'] ?? $professional->public_name),
            'profession_code' => $data['professionCode'] ?? $professional->profession_code,
        ]);

        // A reviewer approved this name and profession, so they cannot change without a new review.
        abort_if($professional->wasChanged(['public_name', 'profession_code'])
            && ($professional->publication_status !== ProfessionalStatus::Draft->value
                || $this->verifications->isAwaitingReview('professional', (string) $professional->user_id)),
            409, 'Reviewed details cannot be changed while the profile is published or under review.');

        if (isset($data['specialtyIds'])) {
            $professional->specialties()->sync($data['specialtyIds']);
        }
    }
}
