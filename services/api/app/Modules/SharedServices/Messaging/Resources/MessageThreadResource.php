<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Resources;

use App\Modules\SharedServices\Messaging\Models\MessageParticipant;
use App\Modules\SharedServices\Messaging\Models\MessageThread;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class MessageThreadResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var MessageThread $thread */
        $thread = $this->resource;

        return [
            'id' => $thread->id,
            'workspaceId' => $thread->workspace_id,
            'patientId' => $thread->patient_id,
            'appointmentId' => $thread->appointment_id,
            'subject' => $thread->subject,
            'status' => $thread->status->value,
            'version' => $thread->version,
            'unreadCount' => $thread->unread_count ?? 0,
            'lastMessageAt' => $thread->last_message_at->toIso8601ZuluString(),
            'createdAt' => $thread->created_at?->toIso8601ZuluString(),
            'participants' => $thread->participants->map(fn (MessageParticipant $participant): array => $this->person($thread, $participant))->values()->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function person(MessageThread $thread, MessageParticipant $participant): array
    {
        $isPatient = $participant->user_id === $thread->patient->user_id;
        $professional = $isPatient ? null : $participant->user->professional;

        return [
            'name' => $isPatient ? $thread->patient->display_name : $professional?->public_name,
            'isPatient' => $isPatient,
            'professionalId' => $professional?->id,
            'status' => $participant->status->value,
        ];
    }
}
