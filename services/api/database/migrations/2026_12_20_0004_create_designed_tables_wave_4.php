<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Wave 4 of the tables designed in docs/database/data-dictionary.json.
 *
 * 20 tables: stock_transfers, stock_transfer_items, distribution_orders, distribution_items, stock_returns, product_recalls, integration_ingress_events, external_organizations, patient_match_reviews, exchange_reconciliations, ai_request_sources, ai_usage_events, ai_feedback, consent_versions, consent_directives, compliance_assessments, assurance_reviews, analytics_report_runs, content_pages, articles.
 *
 * Columns, types, nullability, defaults and foreign keys come from the design.
 * CHECK constraints, partial unique indexes, exclusion constraints, arrays and
 * append-only triggers are Postgres-only, so they are guarded; the test suite
 * runs on SQLite.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transfers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('from_warehouse_id')->constrained('warehouses')->restrictOnDelete();
            $table->foreignUuid('to_warehouse_id')->constrained('warehouses')->restrictOnDelete();
            $table->string('transfer_number', 32);
            $table->foreignUuid('requested_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('sent_at')->nullable();
            $table->timestampTz('received_at')->nullable();
            $table->foreignUuid('received_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['from_warehouse_id', 'transfer_number']);
            $table->index(['received_by']);
            $table->index(['requested_by']);
            $table->index(['to_warehouse_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE stock_transfers ADD CONSTRAINT stock_transfers_status_enum CHECK (status IN ('draft', 'sent', 'received', 'cancelled'))");
            DB::statement("ALTER TABLE stock_transfers ADD CONSTRAINT stock_transfers_check_1 CHECK (from_warehouse_id <> to_warehouse_id)");
        }

        Schema::create('stock_transfer_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('transfer_id')->constrained('stock_transfers')->restrictOnDelete();
            $table->foreignUuid('batch_id')->constrained('product_batches')->restrictOnDelete();
            $table->decimal('quantity', 18, 6);
            $table->decimal('received_quantity', 18, 6)->nullable();
            $table->timestampsTz();
            $table->unique(['transfer_id', 'batch_id']);
            $table->index(['batch_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE stock_transfer_items ADD CONSTRAINT stock_transfer_items_check_1 CHECK (quantity > 0)");
            DB::statement("ALTER TABLE stock_transfer_items ADD CONSTRAINT stock_transfer_items_check_2 CHECK (received_quantity between 0 and quantity)");
        }

        Schema::create('distribution_orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('warehouse_id')->constrained('warehouses')->restrictOnDelete();
            $table->foreignUuid('recipient_id')->constrained('organizations')->restrictOnDelete();
            $table->string('order_number', 32);
            $table->foreignUuid('requested_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('dispatched_at')->nullable();
            $table->timestampTz('delivered_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['warehouse_id', 'order_number']);
            $table->index(['recipient_id']);
            $table->index(['requested_by']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE distribution_orders ADD CONSTRAINT distribution_orders_status_enum CHECK (status IN ('draft', 'approved', 'dispatched', 'delivered', 'cancelled'))");
        }

        Schema::create('distribution_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('distribution_id')->constrained('distribution_orders')->restrictOnDelete();
            $table->foreignUuid('batch_id')->constrained('product_batches')->restrictOnDelete();
            $table->decimal('quantity', 18, 6);
            $table->timestampsTz();
            $table->unique(['distribution_id', 'batch_id']);
            $table->index(['batch_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE distribution_items ADD CONSTRAINT distribution_items_check_1 CHECK (quantity > 0)");
        }

        Schema::create('stock_returns', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('warehouse_id')->constrained('warehouses')->restrictOnDelete();
            $table->foreignUuid('batch_id')->constrained('product_batches')->restrictOnDelete();
            $table->foreignUuid('supplier_id')->nullable()->constrained('suppliers')->restrictOnDelete();
            $table->foreignUuid('dispense_id')->nullable()->constrained('medication_dispenses')->restrictOnDelete();
            $table->decimal('quantity', 18, 6);
            $table->string('reason_code', 64);
            $table->foreignUuid('recorded_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('movement_id')->nullable()->constrained('stock_movements')->restrictOnDelete();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['batch_id']);
            $table->index(['dispense_id']);
            $table->index(['movement_id']);
            $table->index(['recorded_by']);
            $table->index(['supplier_id']);
            $table->index(['warehouse_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE stock_returns ADD CONSTRAINT stock_returns_status_enum CHECK (status IN ('requested', 'accepted', 'rejected', 'completed'))");
            DB::statement("ALTER TABLE stock_returns ADD CONSTRAINT stock_returns_check_1 CHECK (quantity > 0)");
        }

        Schema::create('product_recalls', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('batch_id')->constrained('product_batches')->restrictOnDelete();
            $table->string('reference', 64)->nullable();
            $table->text('reason');
            $table->string('severity', 16);
            $table->foreignUuid('initiated_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('initiated_at');
            $table->timestampTz('closed_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['batch_id']);
            $table->index(['initiated_by']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE product_recalls ADD CONSTRAINT product_recalls_severity_enum CHECK (severity IN ('low', 'medium', 'high'))");
            DB::statement("ALTER TABLE product_recalls ADD CONSTRAINT product_recalls_status_enum CHECK (status IN ('active', 'closed'))");
            DB::statement("ALTER TABLE product_recalls ADD CONSTRAINT product_recalls_check_1 CHECK ((status = 'closed') = (closed_at is not null))");
            DB::statement("CREATE UNIQUE INDEX product_recalls_batch_id_uniq ON product_recalls (batch_id) WHERE status = 'active'");
        }

        Schema::create('integration_ingress_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('connection_id')->nullable()->constrained('system_connections')->restrictOnDelete();
            $table->uuid('correlation_id');
            $table->char('source_digest', 64)->nullable();
            $table->string('outcome', 16);
            $table->string('error_code', 64)->nullable();
            $table->timestampTz('received_at');
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['connection_id', 'received_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE integration_ingress_events ADD CONSTRAINT integration_ingress_events_outcome_enum CHECK (outcome IN ('accepted', 'rejected', 'rate_limited'))");
            DB::statement("CREATE TRIGGER preserve_integration_ingress_events BEFORE UPDATE OR DELETE ON integration_ingress_events FOR EACH ROW EXECUTE FUNCTION reject_evidence_change()");
        }

        Schema::create('external_organizations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('external_system_id')->constrained('external_systems')->restrictOnDelete();
            $table->foreignUuid('organization_id')->nullable()->constrained('organizations')->restrictOnDelete();
            $table->foreignUuid('facility_id')->nullable()->constrained('healthcare_facilities')->restrictOnDelete();
            $table->string('external_key', 128);
            $table->string('external_name', 200);
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['external_system_id', 'external_key']);
            $table->index(['facility_id']);
            $table->index(['organization_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE external_organizations ADD CONSTRAINT external_organizations_status_enum CHECK (status IN ('unmatched', 'matched', 'rejected'))");
        }

        Schema::create('patient_match_reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('external_system_id')->nullable()->constrained('external_systems')->restrictOnDelete();
            $table->text('external_key_encrypted')->nullable();
            $table->foreignUuid('first_patient_id')->nullable()->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('candidate_patient_id')->nullable()->constrained('patients')->restrictOnDelete();
            $table->jsonb('match_reasons');
            $table->foreignUuid('reviewer_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('reviewed_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['candidate_patient_id']);
            $table->index(['external_system_id']);
            $table->index(['first_patient_id']);
            $table->index(['reviewer_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE patient_match_reviews ADD CONSTRAINT patient_match_reviews_status_enum CHECK (status IN ('open', 'same_person', 'different', 'cannot_decide'))");
            DB::statement("ALTER TABLE patient_match_reviews ADD CONSTRAINT patient_match_reviews_check_1 CHECK (num_nonnulls(external_system_id,first_patient_id) = 1 and (external_system_id is null) = (external_key_encrypted is null))");
            DB::statement("ALTER TABLE patient_match_reviews ADD CONSTRAINT patient_match_reviews_check_2 CHECK ((status = 'open') = (reviewed_at is null) and first_patient_id <> candidate_patient_id)");
        }

        Schema::create('exchange_reconciliations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('exchange_id')->constrained('exchange_transactions')->restrictOnDelete();
            $table->string('difference_code', 64);
            $table->foreignUuid('reviewer_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('resolution_code', 64)->nullable();
            $table->timestampTz('resolved_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['exchange_id']);
            $table->index(['reviewer_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE exchange_reconciliations ADD CONSTRAINT exchange_reconciliations_status_enum CHECK (status IN ('open', 'resolved'))");
            DB::statement("ALTER TABLE exchange_reconciliations ADD CONSTRAINT exchange_reconciliations_check_1 CHECK ((status = 'resolved') = (resolved_at is not null))");
        }

        Schema::create('ai_request_sources', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ai_request_id')->constrained('ai_requests')->restrictOnDelete();
            $table->foreignUuid('record_id')->constrained('patient_records')->restrictOnDelete();
            $table->integer('record_version');
            $table->timestampsTz();
            $table->unique(['ai_request_id', 'record_id']);
            $table->index(['record_id']);
        });

        Schema::create('ai_usage_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ai_request_id')->constrained('ai_requests')->restrictOnDelete();
            $table->integer('input_tokens')->nullable();
            $table->integer('output_tokens')->nullable();
            $table->integer('duration_ms')->nullable();
            $table->bigInteger('cost_micro')->nullable();
            $table->timestampTz('occurred_at');
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['ai_request_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE ai_usage_events ADD CONSTRAINT ai_usage_events_check_1 CHECK (input_tokens >= 0 and output_tokens >= 0)");
            DB::statement("CREATE TRIGGER preserve_ai_usage_events BEFORE UPDATE OR DELETE ON ai_usage_events FOR EACH ROW EXECUTE FUNCTION reject_evidence_change()");
        }

        Schema::create('ai_feedback', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('output_id')->constrained('ai_outputs')->restrictOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->boolean('helpful')->default(false);
            $table->string('reason_code', 64)->nullable();
            $table->text('comment')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['output_id', 'user_id']);
            $table->index(['user_id']);
        });

        Schema::create('consent_versions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('version', 16)->default('1');
            $table->string('language', 5);
            $table->string('title', 200);
            $table->text('body');
            $table->char('body_sha256', 64);
            $table->foreignUuid('published_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('effective_from');
            $table->timestampTz('created_at')->useCurrent();
            $table->unique(['version', 'language']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE consent_versions ADD CONSTRAINT consent_versions_language_enum CHECK (language IN ('en', 'bn'))");
            DB::statement("CREATE TRIGGER preserve_consent_versions BEFORE UPDATE OR DELETE ON consent_versions FOR EACH ROW EXECUTE FUNCTION reject_evidence_change()");
        }

        Schema::create('consent_directives', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->string('record_kind', 32)->nullable();
            $table->foreignUuid('record_id')->nullable()->constrained('patient_records')->restrictOnDelete();
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('lifted_at')->nullable();
            $table->foreignUuid('lifted_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE consent_directives ADD CONSTRAINT consent_directives_check_1 CHECK (num_nonnulls(record_kind, record_id) = 1)");
            DB::statement("ALTER TABLE consent_directives ADD CONSTRAINT consent_directives_check_2 CHECK ((lifted_at IS NULL) = (lifted_by IS NULL))");
            DB::statement("CREATE UNIQUE INDEX consent_directives_patient_id_record_kind_uniq ON consent_directives (patient_id, record_kind) WHERE (lifted_at IS NULL) AND (record_kind IS NOT NULL)");
            DB::statement("CREATE UNIQUE INDEX consent_directives_record_id_uniq ON consent_directives (record_id) WHERE (lifted_at IS NULL) AND (record_id IS NOT NULL)");
        }

        Schema::create('compliance_assessments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->string('framework', 100);
            $table->foreignUuid('assessor_id')->constrained('users')->restrictOnDelete();
            $table->timestampTz('assessed_at')->nullable();
            $table->string('result', 16)->nullable();
            $table->foreignUuid('document_id')->nullable()->constrained('documents')->restrictOnDelete();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['assessor_id']);
            $table->index(['document_id']);
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE compliance_assessments ADD CONSTRAINT compliance_assessments_result_enum CHECK (result IN ('met', 'partly_met', 'not_met'))");
            DB::statement("ALTER TABLE compliance_assessments ADD CONSTRAINT compliance_assessments_status_enum CHECK (status IN ('planned', 'in_progress', 'completed'))");
            DB::statement("ALTER TABLE compliance_assessments ADD CONSTRAINT compliance_assessments_check_1 CHECK ((status = 'completed') = (result is not null))");
        }

        Schema::create('assurance_reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('reviewer_id')->constrained('users')->restrictOnDelete();
            $table->string('subject_type', 64);
            $table->uuid('subject_id')->nullable();
            $table->string('outcome', 16);
            $table->text('comment')->nullable();
            $table->timestampTz('reviewed_at');
            $table->timestampsTz();
            $table->index(['reviewer_id']);
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE assurance_reviews ADD CONSTRAINT assurance_reviews_outcome_enum CHECK (outcome IN ('passed', 'needs_action', 'failed'))");
        }

        Schema::create('analytics_report_runs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('requested_by')->constrained('users')->restrictOnDelete();
            $table->string('report_kind', 64);
            $table->string('purpose', 255);
            $table->jsonb('parameters');
            $table->smallInteger('smallest_group');
            $table->foreignUuid('document_id')->nullable()->constrained('documents')->restrictOnDelete();
            $table->string('status', 16);
            $table->timestampTz('finished_at')->nullable();
            $table->string('error_code', 64)->nullable();
            $table->timestampsTz();
            $table->index(['document_id']);
            $table->index(['requested_by']);
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE analytics_report_runs ADD CONSTRAINT analytics_report_runs_status_enum CHECK (status IN ('queued', 'running', 'completed', 'failed'))");
            DB::statement("ALTER TABLE analytics_report_runs ADD CONSTRAINT analytics_report_runs_check_1 CHECK (smallest_group >= 10)");
        }

        Schema::create('content_pages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('page_type', 16);
            $table->string('slug', 190);
            $table->string('language', 16);
            $table->string('title', 200);
            $table->text('body');
            $table->foreignUuid('author_id')->constrained('users')->restrictOnDelete();
            $table->string('publication_status', 16);
            $table->timestampTz('published_at')->nullable();
            $table->integer('position')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['page_type', 'slug', 'language']);
            $table->index(['author_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE content_pages ADD CONSTRAINT content_pages_page_type_enum CHECK (page_type IN ('page', 'help', 'faq', 'legal', 'partner'))");
            DB::statement("ALTER TABLE content_pages ADD CONSTRAINT content_pages_language_enum CHECK (language IN ('en', 'bn'))");
            DB::statement("ALTER TABLE content_pages ADD CONSTRAINT content_pages_publication_status_enum CHECK (publication_status IN ('draft', 'in_review', 'published', 'archived'))");
            DB::statement("ALTER TABLE content_pages ADD CONSTRAINT content_pages_check_1 CHECK (publication_status <> 'published' or published_at is not null)");
        }

        Schema::create('articles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('category', 16);
            $table->string('slug', 190);
            $table->string('language', 16);
            $table->string('title', 200);
            $table->text('summary')->nullable();
            $table->text('body');
            $table->foreignUuid('author_id')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('medical_reviewer_id')->nullable()->constrained('professionals')->restrictOnDelete();
            $table->date('reviewed_on')->nullable();
            $table->string('publication_status', 16);
            $table->timestampTz('published_at')->nullable();
            $table->foreignUuid('specialty_id')->nullable()->constrained('specialties')->restrictOnDelete();
            $table->foreignUuid('cover_media_id')->nullable()->constrained('media_assets')->restrictOnDelete();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['slug', 'language']);
            $table->index(['author_id']);
            $table->index(['medical_reviewer_id']);
            $table->index(['specialty_id', 'publication_status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE articles ADD CONSTRAINT articles_category_enum CHECK (category IN ('news', 'health'))");
            DB::statement("ALTER TABLE articles ADD CONSTRAINT articles_language_enum CHECK (language IN ('en', 'bn'))");
            DB::statement("ALTER TABLE articles ADD CONSTRAINT articles_publication_status_enum CHECK (publication_status IN ('draft', 'in_review', 'published', 'archived'))");
            DB::statement("ALTER TABLE articles ADD CONSTRAINT articles_check_1 CHECK (publication_status <> 'published' or published_at is not null)");
            DB::statement("ALTER TABLE articles ADD CONSTRAINT articles_check_2 CHECK (category <> 'health' or publication_status <> 'published' or medical_reviewer_id is not null)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
        Schema::dropIfExists('content_pages');
        Schema::dropIfExists('analytics_report_runs');
        Schema::dropIfExists('assurance_reviews');
        Schema::dropIfExists('compliance_assessments');
        Schema::dropIfExists('consent_directives');
        Schema::dropIfExists('consent_versions');
        Schema::dropIfExists('ai_feedback');
        Schema::dropIfExists('ai_usage_events');
        Schema::dropIfExists('ai_request_sources');
        Schema::dropIfExists('exchange_reconciliations');
        Schema::dropIfExists('patient_match_reviews');
        Schema::dropIfExists('external_organizations');
        Schema::dropIfExists('integration_ingress_events');
        Schema::dropIfExists('product_recalls');
        Schema::dropIfExists('stock_returns');
        Schema::dropIfExists('distribution_items');
        Schema::dropIfExists('distribution_orders');
        Schema::dropIfExists('stock_transfer_items');
        Schema::dropIfExists('stock_transfers');
    }
};
