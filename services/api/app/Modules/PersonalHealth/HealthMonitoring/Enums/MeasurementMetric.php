<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthMonitoring\Enums;

enum MeasurementMetric: string
{
    case BloodPressure = 'blood_pressure';
    case BloodGlucose = 'blood_glucose';
    case Weight = 'weight';
    case HeartRate = 'heart_rate';
    case Temperature = 'temperature';
    case SpO2 = 'spo2';
    case Steps = 'steps';
    case Sleep = 'sleep';

    public function label(): string
    {
        return match ($this) {
            self::BloodPressure => 'Blood pressure',
            self::BloodGlucose => 'Blood glucose',
            self::Weight => 'Weight',
            self::HeartRate => 'Heart rate',
            self::Temperature => 'Temperature',
            self::SpO2 => 'Oxygen saturation',
            self::Steps => 'Steps',
            self::Sleep => 'Sleep',
        };
    }

    /** The unit this metric is normally recorded in. */
    public function defaultUnit(): string
    {
        return match ($this) {
            self::BloodPressure => 'mmHg',
            self::BloodGlucose => 'mmol/L',
            self::Weight => 'kg',
            self::HeartRate => 'bpm',
            self::Temperature => '°C',
            self::SpO2 => '%',
            self::Steps => 'steps',
            self::Sleep => 'hours',
        };
    }
}
