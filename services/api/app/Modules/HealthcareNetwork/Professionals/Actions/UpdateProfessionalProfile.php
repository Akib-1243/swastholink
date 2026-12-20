<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Actions;

use App\Modules\HealthcareNetwork\Professionals\Enums\ProfessionalStatus;
use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\Platform\Verification\Services\VerificationService;

final class UpdateProfessionalProfile
{
    /** Request fields the professional may change at any time, and their columns. */
    private const array DETAILS = [
        'bio' => 'bio',
        'qualificationsSummary' => 'qualifications_summary',
        'practiceSinceYear' => 'practice_since_year',
        'publicGender' => 'public_gender',
        'languages' => 'language_codes',
        'registrationPublic' => 'registration_public',
    ];

    public function __construct(private VerificationService $verifications) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Professional $professional, int $version, array $data): void
    {
        $details = [];
        foreach (self::DETAILS as $field => $column) {
            if (array_key_exists($field, $data)) {
                $details[$column] = is_string($data[$field]) ? (trim($data[$field]) ?: null) : $data[$field];
            }
        }
        $professional->changeAtVersion($version, [
            'public_name' => trim((string) ($data['publicName'] ?? $professional->public_name)),
            'profession_code' => $data['professionCode'] ?? $professional->profession_code,
            ...$details,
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
