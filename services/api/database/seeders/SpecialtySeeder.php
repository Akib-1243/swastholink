<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** A starting list. Administrators maintain it afterwards, so existing rows are never changed. */
class SpecialtySeeder extends Seeder
{
    private const array SPECIALTIES = [
        'CARDIOLOGY' => 'Cardiology',
        'DENTISTRY' => 'Dentistry',
        'DERMATOLOGY' => 'Dermatology',
        'ENDOCRINOLOGY' => 'Endocrinology',
        'ENT' => 'Ear, Nose and Throat',
        'GASTROENTEROLOGY' => 'Gastroenterology',
        'GENERAL_MEDICINE' => 'General Medicine',
        'GENERAL_SURGERY' => 'General Surgery',
        'GYNAECOLOGY' => 'Gynaecology and Obstetrics',
        'NEPHROLOGY' => 'Nephrology',
        'NEUROLOGY' => 'Neurology',
        'ONCOLOGY' => 'Oncology',
        'OPHTHALMOLOGY' => 'Ophthalmology',
        'ORTHOPAEDICS' => 'Orthopaedics',
        'PAEDIATRICS' => 'Paediatrics',
        'PSYCHIATRY' => 'Psychiatry',
        'PULMONOLOGY' => 'Pulmonology',
        'RADIOLOGY' => 'Radiology',
        'UROLOGY' => 'Urology',
    ];

    public function run(): void
    {
        foreach (self::SPECIALTIES as $code => $name) {
            Specialty::query()->firstOrCreate(['code' => $code], ['name' => $name, 'slug' => Str::slug($name)]);
        }
    }
}
