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
        Schema::create('ai_governance_reviews', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('task_type', 64)->index();
            $t->string('model_key', 100);
            $t->string('policy_version', 32);
            $t->foreignUuid('reviewer_id')->constrained('users')->restrictOnDelete();
            $t->string('decision', 16);
            $t->timestampTz('reviewed_at');
            $t->unsignedInteger('revision');
            $t->unique(['task_type', 'revision']);
        });
        Schema::create('ai_settings', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('task_type', 64)->unique();
            $t->string('model_key', 100);
            $t->string('policy_version', 32);
            $t->foreignUuid('approved_review_id')->nullable()->constrained('ai_governance_reviews')->restrictOnDelete();
            $t->boolean('enabled')->default(false);
            $t->unsignedInteger('version')->default(1);
        });
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE ai_settings ADD CONSTRAINT ai_approval_required CHECK (NOT enabled OR approved_review_id IS NOT NULL)');
        } elseif (DB::getDriverName() === 'sqlite') {
            foreach (['INSERT', 'UPDATE'] as $op) {
                DB::statement("CREATE TRIGGER ai_approval_$op BEFORE $op ON ai_settings WHEN NEW.enabled AND NEW.approved_review_id IS NULL BEGIN SELECT RAISE(ABORT,'Approval required'); END");
            }
        }
        $id = DB::table('capabilities')->where('code', 'ai.manage')->value('id');
        if (! $id) {
            $id = (string) Str::uuid();
            DB::table('capabilities')->insert(['id' => $id, 'code' => 'ai.manage', 'description' => 'Manage synthetic AI governance', 'created_at' => now(), 'updated_at' => now()]);
        }
        $role = DB::table('roles')->where('code', 'platform_admin')->firstOrFail();
        DB::table('role_capabilities')->insertOrIgnore(['role_id' => $role->id, 'capability_id' => $id, 'created_at' => now(), 'updated_at' => now()]);
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_settings');
        Schema::dropIfExists('ai_governance_reviews');
        $id = DB::table('capabilities')->where('code', 'ai.manage')->value('id');
        DB::table('role_capabilities')->where('capability_id', $id)->delete();
        DB::table('capabilities')->where('id', $id)->delete();
    }
};
