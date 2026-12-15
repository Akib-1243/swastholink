<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Patients\Services;

use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;

final class PatientEnrollmentService
{
    /**
     * @param  array{displayName: string, birthDate?: string|null, administrativeGender?: string|null}  $data
     */
    public function enroll(User $user, array $data): Patient
    {
        abort_unless($user->hasVerifiedEmail(), 403, 'Email verification is required before enrolling.');
        if ($user->patient()->exists()) {
            abort(409, 'Patient participation already exists for this account.');
        }

        return DB::transaction(function () use ($user, $data): Patient {
            $patient = Patient::query()->create([
                'user_id' => $user->id,
                'display_name' => trim($data['displayName']),
                'birth_date' => $data['birthDate'] ?? null,
                'administrative_gender' => $data['administrativeGender'] ?? null,
                'status' => 'active',
            ]);

            $role = Role::query()->where('code', 'patient_self')->first();
            if ($role !== null) {
                $user->roles()->syncWithoutDetaching([$role->id]);
            }

            return $patient;
        });
    }
}
