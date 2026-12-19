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
        Schema::table('diagnostic_orders', function (Blueprint $table): void {
            $table->foreignUuid('performing_workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->string('priority', 16)->default('routine');
            $table->text('clinical_reason')->nullable();
            $table->index(['performing_workspace_id', 'status']);
        });
        Schema::create('diagnostic_order_items', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained('diagnostic_orders')->restrictOnDelete();
            $table->unsignedSmallInteger('position');
            $table->foreignUuid('test_id')->index()->constrained('test_catalog')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['order_id', 'position']);
        });
        Schema::create('specimens', function (Blueprint $table): void {
            $this->base($table, 'expected');
            $table->foreignUuid('workspace_id')->constrained()->restrictOnDelete();
            $table->string('accession_number', 64);
            $table->string('specimen_type', 100);
            $table->timestamp('collected_at')->nullable();
            $table->foreignUuid('collected_by')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->timestamp('received_at')->nullable();
            $table->string('rejected_reason_code', 64)->nullable();
            $table->unique(['workspace_id', 'accession_number']);
        });
        Schema::create('laboratory_work_items', function (Blueprint $table): void {
            $this->base($table, 'queued');
            $table->foreignUuid('workspace_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('specimen_id')->nullable()->index()->constrained()->restrictOnDelete();
            $table->foreignUuid('assigned_to')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->string('bench', 64)->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->index(['workspace_id', 'status']);
        });
        Schema::create('imaging_studies', function (Blueprint $table): void {
            $this->base($table, 'scheduled');
            $table->string('study_uid', 64)->unique();
            $table->string('modality', 16);
            $table->string('body_site', 120)->nullable();
            $table->timestamp('performed_at')->nullable();
        });
        Schema::create('diagnostic_processing_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_item_id')->index()->constrained('diagnostic_order_items')->restrictOnDelete();
            $table->foreignUuid('actor_id')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->string('step', 64);
            $table->string('outcome', 16);
            $table->text('note')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamp('created_at')->nullable();
        });
        Schema::create('diagnostic_quality_reviews', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('report_id')->constrained('diagnostic_reports')->restrictOnDelete();
            $table->foreignUuid('reviewer_id')->index()->constrained('users')->restrictOnDelete();
            $table->string('outcome', 16);
            $table->text('comment')->nullable();
            $table->timestamp('reviewed_at');
            $table->timestamp('created_at')->nullable();
            $table->index(['report_id', 'reviewed_at']);
        });

        DB::statement("CREATE UNIQUE INDEX laboratory_work_items_open_unique ON laboratory_work_items (order_item_id) WHERE status IN ('queued', 'running', 'awaiting_review')");

        if (DB::getDriverName() === 'pgsql') {
            foreach ([
                'diagnostic_orders_priority_check' => ['diagnostic_orders', "priority IN ('routine', 'urgent', 'stat')"],
                'diagnostic_order_items_position_check' => ['diagnostic_order_items', 'position > 0'],
                'specimens_status_check' => ['specimens', "status IN ('expected', 'collected', 'received', 'rejected', 'discarded')"],
                'specimens_times_check' => ['specimens', 'received_at >= collected_at'],
                'specimens_rejected_check' => ['specimens', "status <> 'rejected' OR rejected_reason_code IS NOT NULL"],
                'laboratory_work_items_status_check' => ['laboratory_work_items', "status IN ('queued', 'running', 'awaiting_review', 'done', 'cancelled')"],
                'laboratory_work_items_done_check' => ['laboratory_work_items', "(status = 'done') = (finished_at IS NOT NULL)"],
                'imaging_studies_status_check' => ['imaging_studies', "status IN ('scheduled', 'available', 'reported', 'cancelled')"],
                'imaging_studies_performed_check' => ['imaging_studies', "status NOT IN ('available', 'reported') OR performed_at IS NOT NULL"],
                'diagnostic_processing_events_outcome_check' => ['diagnostic_processing_events', "outcome IN ('passed', 'failed', 'information')"],
                'diagnostic_quality_reviews_outcome_check' => ['diagnostic_quality_reviews', "outcome IN ('approved', 'returned')"],
            ] as $name => [$table, $rule]) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$rule})");
            }
            DB::statement('CREATE TRIGGER preserve_diagnostic_processing_events BEFORE UPDATE OR DELETE ON diagnostic_processing_events FOR EACH ROW EXECUTE FUNCTION reject_evidence_change()');
        }
    }

    public function down(): void
    {
        foreach (['diagnostic_quality_reviews', 'diagnostic_processing_events', 'imaging_studies', 'laboratory_work_items', 'specimens', 'diagnostic_order_items'] as $table) {
            Schema::dropIfExists($table);
        }
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE diagnostic_orders DROP CONSTRAINT diagnostic_orders_priority_check');
        }
        Schema::table('diagnostic_orders', function (Blueprint $table): void {
            $table->dropIndex(['performing_workspace_id', 'status']);
            $table->dropConstrainedForeignId('performing_workspace_id');
            $table->dropColumn(['priority', 'clinical_reason']);
        });
    }

    private function base(Blueprint $table, string $status): void
    {
        $table->uuid('id')->primary();
        $table->foreignUuid('order_item_id')->index()->constrained('diagnostic_order_items')->restrictOnDelete();
        $table->string('status', 16)->default($status);
        $table->unsignedInteger('version')->default(1);
        $table->timestamps();
    }
};
