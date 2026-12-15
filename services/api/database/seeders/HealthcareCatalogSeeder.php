<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Diagnostics\TestCatalog\Models\DiagnosticTest;
use App\Modules\HealthcareAccess\ServiceCatalog\Models\HealthcareService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Starting services and tests. Administrators maintain them afterwards, so existing rows are never changed. */
class HealthcareCatalogSeeder extends Seeder
{
    private const array SERVICES = [
        'DENTAL_CHECKUP' => ['Dental Check-up', 'Examination of teeth and gums.'],
        'EYE_EXAM' => ['Eye Examination', 'Vision and eye health examination.'],
        'GENERAL_CONSULTATION' => ['General Consultation', 'Outpatient visit with a general physician.'],
        'HOME_NURSING' => ['Home Nursing', 'Nursing care at the patient\'s home.'],
        'PHYSIOTHERAPY' => ['Physiotherapy Session', 'Guided treatment for movement and pain.'],
        'SPECIALIST_CONSULTATION' => ['Specialist Consultation', 'Outpatient visit with a specialist.'],
        'TELECONSULTATION' => ['Teleconsultation', 'Consultation by video or phone.'],
        'VACCINATION' => ['Vaccination', 'Administration of a recommended vaccine.'],
    ];

    private const array TESTS = [
        'CBC' => ['Complete Blood Count', 'Blood'],
        'CHEST_XRAY' => ['Chest X-Ray', null],
        'CREATININE' => ['Serum Creatinine', 'Blood'],
        'ECG' => ['Electrocardiogram', null],
        'FBS' => ['Fasting Blood Sugar', 'Blood'],
        'HBA1C' => ['HbA1c', 'Blood'],
        'LIPID_PROFILE' => ['Lipid Profile', 'Blood'],
        'TSH' => ['Thyroid Stimulating Hormone', 'Blood'],
        'URINE_RE' => ['Urine Routine Examination', 'Urine'],
    ];

    public function run(): void
    {
        foreach (self::SERVICES as $code => [$name, $description]) {
            HealthcareService::query()->firstOrCreate(['code' => $code], ['name' => $name, 'slug' => Str::slug($name), 'description' => $description]);
        }
        foreach (self::TESTS as $code => [$name, $specimen]) {
            DiagnosticTest::query()->firstOrCreate(['code' => $code], ['name' => $name, 'slug' => Str::slug($name), 'specimen_type' => $specimen]);
        }
    }
}
