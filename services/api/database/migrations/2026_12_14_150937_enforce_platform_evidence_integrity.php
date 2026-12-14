<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_events', function (Blueprint $table): void {
            $table->string('role_code', 64)->nullable();
            $table->index(['occurred_at', 'id']);
            $table->index(['workspace_id', 'occurred_at', 'id']);
            $table->index(['action', 'occurred_at', 'id']);
        });
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("CREATE OR REPLACE FUNCTION reject_evidence_change() RETURNS trigger LANGUAGE plpgsql AS 'BEGIN RAISE EXCEPTION ''Audit history is append only''; END'");
            DB::statement('CREATE TRIGGER preserve_audit_events BEFORE UPDATE OR DELETE ON audit_events FOR EACH ROW EXECUTE FUNCTION reject_evidence_change()');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP TRIGGER preserve_audit_events ON audit_events');
            DB::statement('DROP FUNCTION reject_evidence_change()');
        }
        Schema::table('audit_events', function (Blueprint $table): void {
            $table->dropColumn('role_code');
            $table->dropIndex(['occurred_at', 'id']);
            $table->dropIndex(['workspace_id', 'occurred_at', 'id']);
            $table->dropIndex(['action', 'occurred_at', 'id']);
        });
    }
};
