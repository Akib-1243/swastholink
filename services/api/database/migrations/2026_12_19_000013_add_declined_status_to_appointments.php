<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * A provider may decline a requested appointment (owner decision, 19 December 2026).
 *
 * The status check is widened, never narrowed, so every existing row stays legal.
 * SQLite has no named check constraints, so only PostgreSQL changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('ALTER TABLE appointments DROP CONSTRAINT IF EXISTS appointments_status_check');
        DB::statement("ALTER TABLE appointments ADD CONSTRAINT appointments_status_check CHECK (status IN ('pending', 'requested', 'confirmed', 'checked_in', 'completed', 'cancelled', 'no_show', 'declined'))");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('ALTER TABLE appointments DROP CONSTRAINT IF EXISTS appointments_status_check');
        DB::statement("ALTER TABLE appointments ADD CONSTRAINT appointments_status_check CHECK (status IN ('pending', 'requested', 'confirmed', 'checked_in', 'completed', 'cancelled', 'no_show'))");
    }
};
