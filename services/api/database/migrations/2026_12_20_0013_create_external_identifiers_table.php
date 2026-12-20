<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Partner id mapping (gap G-11, Slice 22).
 *
 * A partner system's id for one of our records, through one connection. One external value maps to one record per
 * connection and entity type; a repeat with the same record returns the existing row.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('external_identifiers', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('connection_id')->constrained('system_connections')->restrictOnDelete();
            $table->string('entity_type', 32);
            $table->uuid('entity_id');
            $table->string('external_value', 190);
            $table->timestampsTz();
            $table->unique(['connection_id', 'entity_type', 'external_value'], 'external_identifiers_unique');
            $table->index(['connection_id', 'entity_type', 'entity_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE external_identifiers ADD CONSTRAINT external_identifiers_entity_type_enum CHECK (entity_type IN ('patient', 'encounter', 'practitioner', 'organization'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('external_identifiers');
    }
};
