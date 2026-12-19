<?php

use Database\Seeders\RoleSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        (new RoleSeeder)->run();
        Schema::create('membership_invitations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('invited_by')->constrained('users')->restrictOnDelete();
            $table->char('recipient_digest', 64);
            $table->char('token_digest', 64)->unique();
            $table->timestamp('expires_at');
            $table->timestamp('revoked_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();
            $table->index(['workspace_id', 'invited_by']);
        });
        DB::statement('CREATE UNIQUE INDEX one_open_invitation ON membership_invitations(workspace_id,recipient_digest) WHERE accepted_at IS NULL AND revoked_at IS NULL');
        DB::statement("CREATE VIEW organization_memberships AS SELECT w.organization_id,m.user_id,
        MIN(m.joined_at) AS joined_at,
        CASE WHEN MAX(CASE WHEN m.status='active' THEN 1 ELSE 0 END)=1 THEN 'active'
             WHEN MAX(CASE WHEN m.status='suspended' THEN 1 ELSE 0 END)=1 THEN 'suspended'
             ELSE 'revoked' END AS status
        FROM memberships m JOIN workspaces w ON w.id=m.workspace_id WHERE w.organization_id IS NOT NULL
        GROUP BY w.organization_id,m.user_id");
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE membership_invitations ADD CONSTRAINT invitation_single_outcome CHECK (accepted_at IS NULL OR revoked_at IS NULL)');
        }
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS organization_memberships');
        Schema::dropIfExists('membership_invitations');
    }
};
