<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Notifications\Services;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\SharedServices\Notifications\Enums\NotificationTemplate;
use App\Modules\SharedServices\Notifications\Models\Notification;

/** The one way to notify a user. Call inside the transaction of the change, so both are saved or neither. */
final class NotificationService
{
    /** A patient may have no account yet; then there is nobody to tell. */
    public function toPatient(string $patientId, NotificationTemplate $template, string $subjectType, string $subjectId): void
    {
        $userId = Patient::query()->whereKey($patientId)->value('user_id');
        if ($userId !== null) {
            $this->toUser($userId, $template, $subjectType, $subjectId);
        }
    }

    public function toUser(int $userId, NotificationTemplate $template, string $subjectType, string $subjectId): void
    {
        Notification::query()->create([
            'user_id' => $userId,
            'category' => $template->category(),
            'template_key' => $template,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
        ]);
    }
}
