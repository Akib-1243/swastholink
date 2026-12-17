<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A condition is a long-standing problem the patient has.
        Schema::create('conditions', function (Blueprint $table): void {
            $this->entryColumns($table);
            $table->string('display', 255);
            $table->string('clinical_status', 32);
            $table->string('coding_system', 32)->nullable();
            $table->string('code', 64)->nullable();
            $table->string('onset_date', 32)->nullable();
            $table->text('note')->nullable();
        });

        // A procedure is something that was done to the patient.
        Schema::create('procedures', function (Blueprint $table): void {
            $this->entryColumns($table);
            $table->string('display', 255);
            $table->string('clinical_status', 32);
            $table->string('coding_system', 32)->nullable();
            $table->string('code', 64)->nullable();
            $table->text('note')->nullable();
        });

        // An immunization is a vaccine the patient was given.
        Schema::create('immunizations', function (Blueprint $table): void {
            $this->entryColumns($table);
            $table->string('display', 255);
            $table->string('clinical_status', 32);
            $table->string('coding_system', 32)->nullable();
            $table->string('code', 64)->nullable();
            $table->string('lot_number', 64)->nullable();
            $table->string('manufacturer', 128)->nullable();
            $table->string('site', 64)->nullable();
            $table->string('route', 64)->nullable();
        });

        if (DB::getDriverName() === 'pgsql') {
            foreach (['conditions', 'procedures', 'immunizations'] as $table) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$table}_code_check CHECK ((coding_system IS NULL) = (code IS NULL))");
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$table}_status_check CHECK (clinical_status IN ('active', 'inactive', 'resolved'))");
            }
        }
    }

    public function down(): void
    {
        foreach (['immunizations', 'procedures', 'conditions'] as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function entryColumns(Blueprint $table): void
    {
        $table->uuid('id')->primary();
        $table->foreignUuid('record_id')->unique()->constrained('patient_records')->restrictOnDelete();
        $table->timestamps();
    }
};
