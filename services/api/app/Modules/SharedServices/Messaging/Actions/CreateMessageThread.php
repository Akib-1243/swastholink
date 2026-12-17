<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareEpisodes\Services\CareReferences;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Messaging\Models\MessageThread;
use App\Modules\SharedServices\Messaging\Policies\MessageThreadPolicy;
use App\Modules\SharedServices\Messaging\Requests\StoreMessageThreadRequest;
use Illuminate\Validation\ValidationException;

/** Call inside a transaction. */
final class CreateMessageThread
{
    public function __construct(
        private MessageThreadPolicy $policy,
        private CareAccess $care,
        private CareReferences $references,
        private SendMessage $send,
    ) {}

    public function handle(StoreMessageThreadRequest $request, User $user): MessageThread
    {
        $workspaceId = $request->string('workspaceId')->toString();
        $patient = Patient::query()->find($request->string('patientId')->toString());
        $namedId = $request->validated('professionalId');
        $byPatient = $patient !== null && $patient->user_id === $user->id;
        $staffId = $byPatient ? $namedId : $this->policy->staff($user, $workspaceId)?->id;
        if ($byPatient && $staffId === null) {
            throw ValidationException::withMessages(['professionalId' => ['Choose the professional who should answer.']]);
        }
        // One answer for an unknown patient and a patient who is not connected.
        abort_unless($patient !== null && $staffId !== null && $this->policy->connected($patient->id, $workspaceId, $staffId), 403,
            'Messages need an accepted connection between the patient and the provider.');
        if ($patient->user_id === null) {
            throw ValidationException::withMessages(['patientId' => ['This patient has no account, so nobody would read the message.']]);
        }

        $people = [$patient->user_id, $user->id];
        if ($namedId !== null) {
            $named = $this->care->teamMember($namedId, $workspaceId, 'professionalId');
            if ($named->user_id === $patient->user_id || ! $this->policy->connected($patient->id, $workspaceId, $named->id)) {
                throw ValidationException::withMessages(['professionalId' => ['This person is not connected with the patient.']]);
            }
            $people[] = $named->user_id;
        }
        $appointmentId = $request->validated('appointmentId');
        if ($appointmentId !== null) {
            $this->references->appointment($appointmentId, $patient->id, $workspaceId);
        }

        $thread = MessageThread::query()->create([
            'workspace_id' => $workspaceId,
            'patient_id' => $patient->id,
            'appointment_id' => $appointmentId,
            'subject' => $request->validated('subject'),
            'last_message_at' => now(),
        ]);
        foreach (array_unique($people) as $userId) {
            $thread->participants()->create(['user_id' => $userId]);
        }
        $this->send->handle($thread, $user, $request->string('body')->toString());

        return $thread;
    }
}
