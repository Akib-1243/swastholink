<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Specimen event chain (gap G-18, Slice 28).
 *
 * Every step of a specimen's life is kept in order: created, collected, received, rejected, discarded. Rows are
 * never changed (append-only on PostgreSQL), so the chain is the evidence of what happened to the sample.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specimen_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('specimen_id')->constrained('specimens')->restrictOnDelete();
            $table->foreignUuid('actor_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('event_type', 32);
            $table->string('from_status', 16)->nullable();
            $table->string('to_status', 16)->nullable();
            $table->text('note')->nullable();
            $table->unsignedInteger('sequence');
            $table->timestampTz('occurred_at');
            $table->unique(['specimen_id', 'sequence']);
            $table->index(['specimen_id', 'occurred_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE specimen_events ADD CONSTRAINT specimen_events_type_check CHECK (event_type IN ('created', 'collected', 'received', 'rejected', 'discarded'))");
            DB::statement('CREATE TRIGGER preserve_specimen_events BEFORE UPDATE OR DELETE ON specimen_events FOR EACH ROW EXECUTE FUNCTION reject_evidence_change()');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP TRIGGER IF EXISTS preserve_specimen_events ON specimen_events');
        }

        Schema::dropIfExists('specimen_events');
    }
};
