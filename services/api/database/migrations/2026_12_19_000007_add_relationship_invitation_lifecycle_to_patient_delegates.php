<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Add the invitation lifecycle to patient relationships.
 *
 * Issue #42, invite-only slice. A relationship row could be created and
 * revoked, but there was no state to record that an invitation had been sent,
 * answered, or had run out of time. `patient_delegates` held no status, so a
 * row was live from the moment it was created and there was nothing for an
 * accept or a decline to act on.
 *
 * Every new column is nullable and no existing row is touched. A row that
 * predates this migration keeps a null `status`, and a null status means
 * legacy: it was never sent to anybody and it was never accepted. Two
 * independent discriminators keep those rows out of the invitation flow, the
 * missing `invitation_sent_at` and the null `status`, and the check constraint
 * below refuses any non-null status on a row that has no invitation, so a
 * defect in the application cannot promote a legacy row either.
 *
 * `valid_from` and `valid_until` are the relationship's own validity and are
 * left alone. `expires_at` is the invitation deadline and is set separately.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patient_delegates', function (Blueprint $table): void {
            $table->string('status', 24)->nullable()->after('relationship_type');
            $table->timestamp('invitation_sent_at')->nullable()->after('status');
            $table->timestamp('expires_at')->nullable()->after('invitation_sent_at');
            $table->timestamp('accepted_at')->nullable()->after('expires_at');
            $table->timestamp('declined_at')->nullable()->after('accepted_at');
            $table->foreignUuid('decided_by_user_id')->nullable()->after('declined_at')
                ->constrained('users')->nullOnDelete();
        });

        Schema::table('patient_delegates', function (Blueprint $table): void {
            $table->index(['delegate_user_id', 'status'], 'patient_delegates_delegate_status_idx');
            $table->index(['patient_id', 'status'], 'patient_delegates_patient_status_idx');
        });

        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement("ALTER TABLE patient_delegates ADD CONSTRAINT patient_delegates_status_check CHECK (status IS NULL OR status IN ('pending', 'accepted', 'declined', 'expired', 'revoked'))");
        // A withdrawn invitation keeps the decision it already carried. A row
        // that was accepted and then withdrawn still has `accepted_at` set, so
        // the constraint has to allow `revoked` alongside a decision timestamp.
        // A row that was declined and then withdrawn is refused by the
        // application, so `declined_at` is never set on a `revoked` row.
        DB::statement("ALTER TABLE patient_delegates ADD CONSTRAINT patient_delegates_invitation_check CHECK (status IS NULL OR (invitation_sent_at IS NOT NULL AND expires_at IS NOT NULL AND delegate_user_id IS NOT NULL AND ((status = 'accepted' AND accepted_at IS NOT NULL AND declined_at IS NULL) OR (status = 'declined' AND declined_at IS NOT NULL AND accepted_at IS NULL) OR (status = 'pending' AND accepted_at IS NULL AND declined_at IS NULL) OR (status = 'expired' AND accepted_at IS NULL AND declined_at IS NULL) OR (status = 'revoked' AND declined_at IS NULL))))");
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE patient_delegates DROP CONSTRAINT IF EXISTS patient_delegates_invitation_check');
            DB::statement('ALTER TABLE patient_delegates DROP CONSTRAINT IF EXISTS patient_delegates_status_check');
        }

        Schema::table('patient_delegates', function (Blueprint $table): void {
            $table->dropIndex('patient_delegates_patient_status_idx');
            $table->dropIndex('patient_delegates_delegate_status_idx');
            $table->dropForeign(['decided_by_user_id']);
            $table->dropColumn([
                'status',
                'invitation_sent_at',
                'expires_at',
                'accepted_at',
                'declined_at',
                'decided_by_user_id',
            ]);
        });
    }
};
