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
        Schema::table('patient_records', fn (Blueprint $table) => $table->boolean('has_content')->default(false));
        Schema::table('patient_record_amendments', fn (Blueprint $table) => $table->json('previous_content')->nullable());

        Schema::create('encounters', function (Blueprint $table): void {
            $this->entryColumns($table);
            $table->foreignUuid('facility_id')->nullable()->constrained('healthcare_facilities')->restrictOnDelete();
            $table->string('encounter_type', 32);
            $table->timestamp('ended_at')->nullable();
        });
        Schema::create('clinical_notes', function (Blueprint $table): void {
            $this->entryColumns($table);
            $this->encounterColumn($table);
            $table->text('body');
        });
        Schema::create('diagnoses', function (Blueprint $table): void {
            $this->entryColumns($table);
            $this->encounterColumn($table);
            $table->string('coding_system', 32)->nullable();
            $table->string('code', 64)->nullable();
            $table->string('display', 255);
            $table->string('clinical_status', 32);
        });
        Schema::create('allergies', function (Blueprint $table): void {
            $this->entryColumns($table);
            $table->string('substance', 255);
            $table->string('reaction', 500)->nullable();
            $table->string('criticality', 32)->nullable();
            $table->string('clinical_status', 32);
        });
        Schema::create('observations', function (Blueprint $table): void {
            $this->entryColumns($table);
            $this->encounterColumn($table);
            $table->string('code_system', 32)->nullable();
            $table->string('code', 64)->nullable();
            $table->string('display', 255);
            $table->string('value_kind', 16);
            $table->decimal('value_numeric', 16, 6)->nullable();
            $table->text('value_text')->nullable();
            $table->boolean('value_boolean')->nullable();
            $table->string('unit', 64)->nullable();
            $table->string('unit_system', 32)->nullable();
            $table->string('unit_code', 64)->nullable();
        });

        if (DB::getDriverName() === 'pgsql') {
            foreach (['diagnoses' => 'coding_system', 'observations' => 'code_system'] as $table => $system) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$table}_code_check CHECK (({$system} IS NULL) = (code IS NULL))");
            }
            foreach (['diagnoses', 'allergies'] as $table) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$table}_status_check CHECK (clinical_status IN ('active', 'inactive', 'resolved'))");
            }
            DB::statement("ALTER TABLE observations ADD CONSTRAINT observations_value_check CHECK (num_nonnulls(value_numeric, value_text, value_boolean) = 1 AND CASE value_kind WHEN 'numeric' THEN value_numeric IS NOT NULL WHEN 'text' THEN value_text IS NOT NULL WHEN 'boolean' THEN value_boolean IS NOT NULL ELSE false END)");
        }
    }

    public function down(): void
    {
        foreach (['observations', 'allergies', 'diagnoses', 'clinical_notes', 'encounters'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('patient_record_amendments', fn (Blueprint $table) => $table->dropColumn('previous_content'));
        Schema::table('patient_records', fn (Blueprint $table) => $table->dropColumn('has_content'));
    }

    private function entryColumns(Blueprint $table): void
    {
        $table->uuid('id')->primary();
        $table->foreignUuid('record_id')->unique()->constrained('patient_records')->restrictOnDelete();
        $table->timestamps();
    }

    private function encounterColumn(Blueprint $table): void
    {
        $table->foreignUuid('encounter_id')->nullable()->index()->constrained('encounters')->restrictOnDelete();
    }
};
