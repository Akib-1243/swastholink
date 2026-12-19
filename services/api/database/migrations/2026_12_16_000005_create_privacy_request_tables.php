<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('privacy_preferences', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->string('preference_key', 32);
            $table->boolean('enabled')->default(false);
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['user_id', 'preference_key']);
        });

        Schema::create('data_subject_requests', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->index()->constrained('users')->restrictOnDelete();
            $table->foreignUuid('patient_id')->nullable()->constrained('patients')->restrictOnDelete();
            $table->string('request_type', 16);
            $table->text('details')->nullable();
            $table->string('status', 16)->default('received');
            $table->timestamp('due_at');
            $table->foreignUuid('handled_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('reason_code', 64)->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['status', 'due_at']);
        });

        Schema::create('retention_rules', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('record_kind', 64);
            $table->char('jurisdiction', 2);
            $table->string('policy_version', 32);
            $table->unsignedInteger('retention_days')->nullable();
            $table->string('action', 16);
            $table->text('legal_basis');
            $table->foreignUuid('approved_by')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->string('status', 16)->default('draft');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
        });
        DB::statement("CREATE UNIQUE INDEX retention_rules_one_active_idx ON retention_rules (record_kind, jurisdiction) WHERE status = 'active'");

        $this->grantRetentionManagement();

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE privacy_preferences ADD CONSTRAINT privacy_preferences_key_check CHECK (preference_key IN ('ai_assistance', 'analytics', 'marketing'))");
            DB::statement("ALTER TABLE data_subject_requests ADD CONSTRAINT data_subject_requests_type_check CHECK (request_type IN ('access', 'correction', 'portability', 'erasure'))");
            DB::statement("ALTER TABLE data_subject_requests ADD CONSTRAINT data_subject_requests_status_check CHECK (status IN ('received', 'in_review', 'completed', 'refused'))");
            DB::statement("ALTER TABLE data_subject_requests ADD CONSTRAINT data_subject_requests_resolved_check CHECK ((status IN ('completed', 'refused')) = (resolved_at IS NOT NULL))");
            DB::statement("ALTER TABLE data_subject_requests ADD CONSTRAINT data_subject_requests_reason_check CHECK (status <> 'refused' OR reason_code IS NOT NULL)");
            DB::statement("ALTER TABLE retention_rules ADD CONSTRAINT retention_rules_action_check CHECK (action IN ('delete', 'anonymise', 'keep'))");
            DB::statement("ALTER TABLE retention_rules ADD CONSTRAINT retention_rules_status_check CHECK (status IN ('draft', 'active', 'retired'))");
            DB::statement('ALTER TABLE retention_rules ADD CONSTRAINT retention_rules_days_check CHECK (retention_days > 0)');
            DB::statement("ALTER TABLE retention_rules ADD CONSTRAINT retention_rules_period_check CHECK (action = 'keep' OR retention_days IS NOT NULL)");
            DB::statement("ALTER TABLE retention_rules ADD CONSTRAINT retention_rules_approval_check CHECK (status <> 'active' OR approved_by IS NOT NULL)");
        }
    }

    /** Existing installations already have their roles; new ones get them from RoleSeeder. */
    private function grantRetentionManagement(): void
    {
        $role = DB::table('roles')->where('code', 'platform_admin')->value('id');
        if ($role === null || DB::table('capabilities')->where('code', 'retention.manage')->exists()) {
            return;
        }
        $times = ['created_at' => now(), 'updated_at' => now()];
        $capability = (string) Str::uuid();
        DB::table('capabilities')->insert(['id' => $capability, 'code' => 'retention.manage',
            'description' => 'Review how long records are kept', ...$times]);
        DB::table('role_capabilities')->insert(['role_id' => $role, 'capability_id' => $capability, ...$times]);
    }

    public function down(): void
    {
        foreach (['retention_rules', 'data_subject_requests', 'privacy_preferences'] as $table) {
            Schema::dropIfExists($table);
        }
        DB::table('capabilities')->where('code', 'retention.manage')->delete();
    }
};
