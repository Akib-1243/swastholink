<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Privacy\PrivacyPreferences\Models\PrivacyPreference;
use App\Modules\Privacy\PrivacyPreferences\Requests\UpdatePrivacyPreferenceRequest;

/** Call inside a transaction. */
final class UpdatePrivacyPreference
{
    public function __construct(private AuditService $audit) {}

    public function handle(UpdatePrivacyPreferenceRequest $request, PrivacyPreference $preference): void
    {
        $preference->changeAtVersion($request->integer('version'), ['enabled' => $request->boolean('enabled')]);
        $this->audit->record($request, 'privacy_preference.update', 'privacy_preference', $preference->id);
    }
}
