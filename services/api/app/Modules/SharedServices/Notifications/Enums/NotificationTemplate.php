<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Notifications\Enums;

/**
 * Every message the system can send. Never put a name or a health detail in the text:
 * it can be seen on a shared screen, and the page it leads to checks access first.
 */
enum NotificationTemplate: string
{
    case ConsentRequested = 'consent.requested';
    case ConsentGranted = 'consent.granted';
    case ConsentDenied = 'consent.denied';
    case AppointmentBooked = 'appointment.booked';
    case AppointmentConfirmed = 'appointment.confirmed';
    case AppointmentRescheduled = 'appointment.rescheduled';
    case AppointmentCancelled = 'appointment.cancelled';
    case AppointmentDeclined = 'appointment.declined';
    // Sent to the professional when the patient acts on their own appointment.
    case AppointmentPatientCancelled = 'appointment.patient_cancelled';
    case AppointmentPatientRescheduled = 'appointment.patient_rescheduled';
    case MessageReceived = 'message.received';

    public function category(): NotificationCategory
    {
        return match ($this) {
            // Access to records is a security matter, so these can never be turned off.
            self::ConsentRequested, self::ConsentGranted, self::ConsentDenied => NotificationCategory::Security,
            self::AppointmentBooked, self::AppointmentConfirmed, self::AppointmentRescheduled, self::AppointmentCancelled,
            self::AppointmentDeclined, self::AppointmentPatientCancelled, self::AppointmentPatientRescheduled => NotificationCategory::Appointments,
            self::MessageReceived => NotificationCategory::Care,
        };
    }

    public function title(): string
    {
        return match ($this) {
            self::ConsentRequested => 'A provider asks to see your records',
            self::ConsentGranted => 'Your consent request was accepted',
            self::ConsentDenied => 'Your consent request was declined',
            self::AppointmentBooked => 'New appointment',
            self::AppointmentConfirmed => 'Appointment confirmed',
            self::AppointmentRescheduled => 'Appointment time changed',
            self::AppointmentCancelled => 'Appointment cancelled',
            self::AppointmentDeclined => 'Appointment request declined',
            self::AppointmentPatientCancelled => 'A patient cancelled',
            self::AppointmentPatientRescheduled => 'A patient changed the time',
            self::MessageReceived => 'New message',
        };
    }

    public function body(): string
    {
        return match ($this) {
            self::ConsentRequested => 'Nothing is shared until you agree.',
            self::ConsentGranted => 'A patient agreed to share records with you. Check what they agreed to before you open them.',
            self::ConsentDenied => 'A patient did not agree to share records with you.',
            self::AppointmentBooked => 'A provider booked an appointment for you.',
            self::AppointmentConfirmed => 'A provider confirmed your appointment.',
            self::AppointmentRescheduled => 'A provider moved your appointment to another time.',
            self::AppointmentCancelled => 'A provider cancelled your appointment.',
            self::AppointmentDeclined => 'A provider could not take your appointment request. You can book another time.',
            self::AppointmentPatientCancelled => 'A patient cancelled an appointment with you.',
            self::AppointmentPatientRescheduled => 'A patient moved an appointment with you to another time.',
            self::MessageReceived => 'Someone wrote to you. Messages are not for emergencies.',
        };
    }
}
