<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Unique provider event reference on payment_provider_events (Slice 21, gap G-12).
 *
 * A payment gateway may deliver the same callback more than once. The service already records a replay as a
 * duplicate, and this index makes the database refuse a second row for the same (gateway, event_ref) even when
 * two callbacks race. Rows the service stores as duplicates carry a null event_ref, so they never collide:
 * PostgreSQL and SQLite both treat nulls as distinct in a unique index.
 *
 * The table is append-only as the schema register says: on PostgreSQL the evidence trigger refuses updates and
 * deletes, matching the other append-only tables.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Any pre-existing repeat keeps its first row's reference; the others lose it so the index can be built.
        DB::statement(
            'UPDATE payment_provider_events SET event_ref = NULL WHERE event_ref IS NOT NULL AND id NOT IN ('
            .'SELECT keep.id FROM (SELECT id, ROW_NUMBER() OVER (PARTITION BY gateway, event_ref ORDER BY created_at, id) AS rn '
            .'FROM payment_provider_events WHERE event_ref IS NOT NULL) keep WHERE keep.rn = 1)'
        );

        Schema::table('payment_provider_events', function (Blueprint $table): void {
            $table->unique(['gateway', 'event_ref'], 'payment_provider_events_gateway_event_ref_uniq');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE TRIGGER preserve_payment_provider_events BEFORE UPDATE OR DELETE ON payment_provider_events FOR EACH ROW EXECUTE FUNCTION reject_evidence_change()');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP TRIGGER IF EXISTS preserve_payment_provider_events ON payment_provider_events');
        }

        Schema::table('payment_provider_events', function (Blueprint $table): void {
            $table->dropUnique('payment_provider_events_gateway_event_ref_uniq');
        });
    }
};
