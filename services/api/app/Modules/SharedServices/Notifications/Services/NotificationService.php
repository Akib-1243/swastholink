<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Notifications\Services;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\SharedServices\Communication\Queries\CommunicationPreferenceQuery;
use App\Modules\SharedServices\Notifications\Enums\NotificationTemplate;
use App\Modules\SharedServices\Notifications\Models\Notification;

/** The one way to notify a user. Call inside the transaction of the change, so both are saved or neither. */
final class NotificationService
{
    public function __construct(private CommunicationPreferenceQuery $preferences) {}

    /** A patient may have no account yet; then there is nobody to tell. */
    public function toPatient(string $patientId, NotificationTemplate $template, string $subjectType, string $subjectId): void
    {
        $userId = Patient::query()->whereKey($patientId)->value('user_id');
        if ($userId !== null) {
            $this->toUser($userId, $template, $subjectType, $subjectId);
        }
    }

    /** Nothing is stored when the user turned the category off. */
    public function toUser(string $userId, NotificationTemplate $template, string $subjectType, string $subjectId): void
    {
        if (! $this->preferences->wantsInApp($userId, $template->category())) {
            return;
        }
        Notification::query()->create([
            'user_id' => $userId,
            'category' => $template->category(),
            'template_key' => $template,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
        ]);
    }
}
