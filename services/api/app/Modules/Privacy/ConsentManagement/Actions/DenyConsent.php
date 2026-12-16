<?php

declare(strict_types=1);

namespace App\Modules\Privacy\ConsentManagement\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Enums\ConsentStatus;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\Privacy\ConsentManagement\Policies\ConsentPolicy;
use App\Modules\Privacy\ConsentManagement\Services\ConsentHistoryService;
use App\Modules\SharedServices\Notifications\Enums\NotificationTemplate;
use App\Modules\SharedServices\Notifications\Services\NotificationService;

/** The provider may ask again, but has no access meanwhile. */
final class DenyConsent
{
    public function __construct(
        private ConsentPolicy $policy,
        private ConsentHistoryService $history,
        private NotificationService $notifications,
    ) {}

    public function handle(User $actor, Consent $consent): void
    {
        abort_unless($this->policy->decide($actor, $consent->patient), 403);
        $consent->changeFrom(ConsentStatus::Requested, ['status' => ConsentStatus::Denied]);
        $this->history->record($consent, $actor, ConsentStatus::Denied);
        $this->notifications->toUser($consent->requested_by, NotificationTemplate::ConsentDenied, 'consent', $consent->id);
    }
}
