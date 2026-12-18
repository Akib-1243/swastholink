<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Align the discharge type vocabulary with the application.
 *
 * The HealthcareOperations migration wrote a discharge type check that named
 * one vocabulary (recovered, referred, against_advice, absconded, died,
 * other), while the discharge endpoint accepts another (home, hospital,
 * transfer, self, cancelled). On PostgreSQL the check is enforced, so every
 * discharge and every cancellation was refused by the database. SQLite does not
 * enforce check constraints, so the defect was invisible there.
 *
 * The earlier HealthcareAccess migration solved the same problem by replacing
 * its check constraints with the designed vocabulary, so the same is done here.
 * The two vocabularies are kept together: the designed values stay accepted so
 * no stored row becomes invalid, and the values the application writes become
 * accepted so the endpoints work.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('ALTER TABLE inpatient_stays DROP CONSTRAINT IF EXISTS inpatient_stays_discharge_type_check');
        DB::statement("ALTER TABLE inpatient_stays ADD CONSTRAINT inpatient_stays_discharge_type_check CHECK (discharge_type IS NULL OR discharge_type IN ('home', 'hospital', 'transfer', 'self', 'cancelled', 'recovered', 'referred', 'against_advice', 'absconded', 'died', 'other'))");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('ALTER TABLE inpatient_stays DROP CONSTRAINT IF EXISTS inpatient_stays_discharge_type_check');
        DB::statement("ALTER TABLE inpatient_stays ADD CONSTRAINT inpatient_stays_discharge_type_check CHECK (discharge_type IS NULL OR discharge_type IN ('recovered', 'referred', 'against_advice', 'absconded', 'died', 'other'))");
    }
};
