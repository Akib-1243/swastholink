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
        Schema::create('clinical_decision_reviews', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('record_id')->unique()->constrained('patient_records')->restrictOnDelete();
            $table->foreignUuid('ai_request_id')->nullable()->index()->constrained('ai_requests')->restrictOnDelete();
            $table->string('rule_key', 100)->nullable();
            $table->text('recommendation');
            $table->string('status', 16)->default('open');
            $table->foreignUuid('reviewer_id')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->timestampTz('reviewed_at')->nullable();
            $table->text('decision_reason')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE clinical_decision_reviews ADD CONSTRAINT clinical_decision_reviews_status_check CHECK (status IN ('open', 'accepted', 'rejected'))");
            DB::statement('ALTER TABLE clinical_decision_reviews ADD CONSTRAINT clinical_decision_reviews_source_check CHECK (num_nonnulls(ai_request_id, rule_key) = 1)');
            DB::statement("ALTER TABLE clinical_decision_reviews ADD CONSTRAINT clinical_decision_reviews_review_check CHECK ((status = 'open') = (reviewed_at IS NULL) AND (status = 'open' OR reviewer_id IS NOT NULL))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_decision_reviews');
    }
};
