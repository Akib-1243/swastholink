<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Reviews\Actions;

use App\Modules\HealthcareAccess\Reviews\Models\Review;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Only the patient who had a completed visit reviews it, once. A review waits
 * for moderation before anyone else sees it. The professional, facility and
 * offering are copied from the visit, never taken from the form.
 */
final class CreateReview
{
    /**
     * @param  array<string, mixed>  $input  the validated body
     */
    public function handle(array $input, User $actor): Review
    {
        $patientId = DB::table('patients')->where('user_id', $actor->id)->where('status', 'active')->value('id');
        abort_unless(is_string($patientId), 403, 'Only a patient can review a visit.');

        if (isset($input['bookingId'])) {
            $visit = DB::table('bookings')->where('id', $input['bookingId'])->first(['patient_id', 'status', 'service_offering_id', 'appointment_id']);
            $appointment = $visit?->appointment_id !== null ? DB::table('appointments')->where('id', $visit->appointment_id)->first(['professional_id', 'facility_id']) : null;
            $copied = ['booking_id' => $input['bookingId'], 'service_offering_id' => $visit?->service_offering_id,
                'professional_id' => $appointment?->professional_id, 'facility_id' => $appointment?->facility_id];
        } else {
            $visit = DB::table('appointments')->where('id', $input['appointmentId'])->first(['patient_id', 'status', 'professional_id', 'facility_id']);
            $copied = ['appointment_id' => $input['appointmentId'], 'professional_id' => $visit?->professional_id, 'facility_id' => $visit?->facility_id];
        }
        // The same answer for somebody else's visit, so an id cannot be tested here.
        abort_unless($visit !== null && $visit->patient_id === $patientId, 404);
        abort_unless($visit->status === 'completed', 409, 'Only a completed visit can be reviewed.');
        $key = isset($input['bookingId']) ? 'booking_id' : 'appointment_id';
        abort_if(Review::query()->where($key, $copied[$key])->exists(), 409, 'This visit is already reviewed.');

        return Review::query()->create($copied + [
            'author_id' => $actor->id,
            'rating' => $input['rating'],
            'body' => $input['body'] ?? null,
            'display_anonymous' => $input['displayAnonymous'] ?? false,
            'moderation_status' => 'pending',
        ])->refresh();
    }
}
