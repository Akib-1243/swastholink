<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Wave 5 of the tables designed in docs/database/data-dictionary.json.
 *
 * 20 tables: announcements, banners, featured_content, seo_metadata, job_openings, document_records, workflow_instances, workflow_steps, webhook_subscriptions, outbox_events, webhook_deliveries, notification_deliveries, professional_achievements, facility_hours, facility_amenities, facility_media, saved_providers, review_aspects, promotion_redemptions, order_prescriptions.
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
        Schema::create('announcements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->string('audience', 16);
            $table->string('title', 200);
            $table->text('body');
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('starts_at');
            $table->timestampTz('ends_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['created_by']);
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE announcements ADD CONSTRAINT announcements_audience_enum CHECK (audience IN ('everyone', 'patients', 'professionals', 'workspace'))");
            DB::statement("ALTER TABLE announcements ADD CONSTRAINT announcements_status_enum CHECK (status IN ('draft', 'published', 'archived'))");
            DB::statement("ALTER TABLE announcements ADD CONSTRAINT announcements_check_1 CHECK (ends_at > starts_at)");
            DB::statement("ALTER TABLE announcements ADD CONSTRAINT announcements_check_2 CHECK ((audience = 'workspace') = (workspace_id is not null))");
        }

        Schema::create('banners', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 200);
            $table->foreignUuid('media_id')->nullable()->constrained('media_assets')->restrictOnDelete();
            $table->string('destination_path', 300)->nullable();
            $table->timestampTz('starts_at');
            $table->timestampTz('ends_at')->nullable();
            $table->integer('position');
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['media_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE banners ADD CONSTRAINT banners_status_enum CHECK (status IN ('draft', 'published', 'archived'))");
            DB::statement("ALTER TABLE banners ADD CONSTRAINT banners_check_1 CHECK (ends_at > starts_at)");
            DB::statement("ALTER TABLE banners ADD CONSTRAINT banners_check_2 CHECK (destination_path like '/%' and destination_path not like '//%')");
        }

        Schema::create('featured_content', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('page_id')->nullable()->constrained('content_pages')->restrictOnDelete();
            $table->foreignUuid('article_id')->nullable()->constrained('articles')->restrictOnDelete();
            $table->foreignUuid('provider_profile_id')->nullable()->constrained('provider_profiles')->restrictOnDelete();
            $table->integer('position');
            $table->boolean('sponsored')->default(false);
            $table->timestampTz('starts_at');
            $table->timestampTz('ends_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['article_id']);
            $table->index(['page_id']);
            $table->index(['provider_profile_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE featured_content ADD CONSTRAINT featured_content_status_enum CHECK (status IN ('active', 'inactive'))");
            DB::statement("ALTER TABLE featured_content ADD CONSTRAINT featured_content_check_1 CHECK (num_nonnulls(page_id,article_id,provider_profile_id) = 1)");
        }

        Schema::create('seo_metadata', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('page_id')->nullable()->constrained('content_pages')->restrictOnDelete();
            $table->foreignUuid('article_id')->nullable()->constrained('articles')->restrictOnDelete();
            $table->string('route_path', 300)->nullable();
            $table->string('title', 200);
            $table->string('description', 320)->nullable();
            $table->string('canonical_path', 300)->nullable();
            $table->boolean('noindex')->default(false);
            $table->integer('version')->default(1);
            $table->timestampsTz();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE seo_metadata ADD CONSTRAINT seo_metadata_check_1 CHECK (num_nonnulls(page_id,article_id,route_path) = 1)");
            DB::statement("CREATE UNIQUE INDEX seo_metadata_article_id_uniq ON seo_metadata (article_id) WHERE article_id IS NOT NULL");
            DB::statement("CREATE UNIQUE INDEX seo_metadata_page_id_uniq ON seo_metadata (page_id) WHERE page_id IS NOT NULL");
            DB::statement("CREATE UNIQUE INDEX seo_metadata_route_path_uniq ON seo_metadata (route_path) WHERE route_path IS NOT NULL");
        }

        Schema::create('job_openings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug', 190);
            $table->string('title', 200);
            $table->string('location', 150);
            $table->text('body');
            $table->date('closes_on')->nullable();
            $table->string('publication_status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['slug']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE job_openings ADD CONSTRAINT job_openings_publication_status_enum CHECK (publication_status IN ('draft', 'published', 'closed'))");
        }

        Schema::create('document_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('document_id')->constrained('documents')->restrictOnDelete();
            $table->foreignUuid('record_id')->constrained('patient_records')->restrictOnDelete();
            $table->timestampsTz();
            $table->unique(['document_id', 'record_id']);
            $table->index(['record_id']);
        });

        Schema::create('workflow_instances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->string('workflow_key', 100);
            $table->string('workflow_version', 32);
            $table->string('subject_type', 64);
            $table->uuid('subject_id');
            $table->foreignUuid('started_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('status', 16);
            $table->timestampTz('finished_at')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['started_by']);
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE workflow_instances ADD CONSTRAINT workflow_instances_status_enum CHECK (status IN ('running', 'completed', 'cancelled'))");
            DB::statement("CREATE UNIQUE INDEX workflow_instances_workflow_key_subject_type_subject_id_uniq ON workflow_instances (workflow_key, subject_type, subject_id) WHERE status = 'running'");
        }

        Schema::create('workflow_steps', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('instance_id')->constrained('workflow_instances')->restrictOnDelete();
            $table->string('step_key', 100);
            $table->smallInteger('position');
            $table->foreignUuid('assigned_to')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('due_at')->nullable();
            $table->foreignUuid('completed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('completed_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['instance_id', 'step_key']);
            $table->index(['assigned_to']);
            $table->index(['completed_by']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE workflow_steps ADD CONSTRAINT workflow_steps_status_enum CHECK (status IN ('waiting', 'open', 'done', 'skipped'))");
        }

        Schema::create('webhook_subscriptions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('connection_id')->constrained('system_connections')->restrictOnDelete();
            $table->string('event_type', 120);
            $table->string('target_url', 500);
            $table->text('secret_encrypted');
            $table->timestampTz('secret_rotated_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['connection_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE webhook_subscriptions ADD CONSTRAINT webhook_subscriptions_status_enum CHECK (status IN ('active', 'paused', 'disabled'))");
            DB::statement("ALTER TABLE webhook_subscriptions ADD CONSTRAINT webhook_subscriptions_check_1 CHECK (target_url like 'https://%')");
            DB::statement("CREATE UNIQUE INDEX webhook_subscriptions_connection_id_event_type_target_url_uniq ON webhook_subscriptions (connection_id, event_type, target_url) WHERE status <> 'disabled'");
        }

        Schema::create('outbox_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('event_type', 120);
            $table->string('subject_type', 64);
            $table->uuid('subject_id');
            $table->jsonb('payload');
            $table->timestampTz('available_at');
            $table->timestampTz('processed_at')->nullable();
            $table->smallInteger('attempts')->default(0);
            $table->string('last_error_code', 64)->nullable();
            $table->timestampsTz();
            $table->index(['available_at']);
        });

        Schema::create('webhook_deliveries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('subscription_id')->constrained('webhook_subscriptions')->restrictOnDelete();
            $table->foreignUuid('outbox_event_id')->constrained('outbox_events')->restrictOnDelete();
            $table->smallInteger('attempts')->default(0);
            $table->smallInteger('response_code')->nullable();
            $table->timestampTz('next_attempt_at')->nullable();
            $table->timestampTz('delivered_at')->nullable();
            $table->string('status', 16);
            $table->timestampsTz();
            $table->unique(['subscription_id', 'outbox_event_id']);
            $table->index(['next_attempt_at']);
            $table->index(['outbox_event_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE webhook_deliveries ADD CONSTRAINT webhook_deliveries_status_enum CHECK (status IN ('pending', 'delivered', 'failed'))");
        }

        Schema::create('notification_deliveries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('notification_id')->constrained('notifications')->restrictOnDelete();
            $table->string('channel', 16);
            $table->string('status', 16);
            $table->smallInteger('attempts')->default(0);
            $table->string('provider_ref', 190)->nullable();
            $table->timestampTz('next_attempt_at')->nullable();
            $table->string('error_code', 64)->nullable();
            $table->timestampsTz();
            $table->unique(['notification_id', 'channel']);
            $table->index(['status', 'next_attempt_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE notification_deliveries ADD CONSTRAINT notification_deliveries_channel_enum CHECK (channel IN ('email', 'sms'))");
            DB::statement("ALTER TABLE notification_deliveries ADD CONSTRAINT notification_deliveries_status_enum CHECK (status IN ('pending', 'sent', 'delivered', 'failed'))");
        }

        Schema::create('professional_achievements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('professional_id')->constrained('professionals')->restrictOnDelete();
            $table->string('kind', 16);
            $table->string('title', 200);
            $table->string('issuer', 200)->nullable();
            $table->smallInteger('year')->nullable();
            $table->string('url', 500)->nullable();
            $table->smallInteger('position');
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['professional_id', 'kind', 'position']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE professional_achievements ADD CONSTRAINT professional_achievements_kind_enum CHECK (kind IN ('award', 'membership', 'fellowship', 'publication', 'training'))");
        }

        Schema::create('facility_hours', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('facility_id')->constrained('healthcare_facilities')->restrictOnDelete();
            $table->string('service_scope', 16)->default('general');
            $table->smallInteger('weekday');
            $table->time('opens_at');
            $table->time('closes_at');
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['facility_id', 'service_scope', 'weekday', 'opens_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE facility_hours ADD CONSTRAINT facility_hours_service_scope_enum CHECK (service_scope IN ('general', 'outpatient', 'emergency', 'pharmacy', 'laboratory'))");
            DB::statement("ALTER TABLE facility_hours ADD CONSTRAINT facility_hours_check_1 CHECK (weekday between 0 and 6)");
        }

        Schema::create('facility_amenities', function (Blueprint $table) {
            $table->foreignUuid('facility_id')->constrained('healthcare_facilities')->restrictOnDelete();
            $table->string('amenity_code', 64);
            $table->string('note', 200)->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->primary(['facility_id', 'amenity_code']);
            $table->index(['amenity_code']);
        });

        Schema::create('facility_media', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('facility_id')->constrained('healthcare_facilities')->restrictOnDelete();
            $table->foreignUuid('media_id')->constrained('media_assets')->restrictOnDelete();
            $table->smallInteger('position');
            $table->string('caption', 200)->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->unique(['facility_id', 'media_id']);
            $table->index(['facility_id', 'position']);
        });

        Schema::create('saved_providers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('professional_id')->nullable()->constrained('professionals')->restrictOnDelete();
            $table->foreignUuid('facility_id')->nullable()->constrained('healthcare_facilities')->restrictOnDelete();
            $table->foreignUuid('service_offering_id')->nullable()->constrained('service_offerings')->restrictOnDelete();
            $table->timestampTz('created_at')->useCurrent();
            $table->unique(['user_id', 'professional_id']);
            $table->unique(['user_id', 'facility_id']);
            $table->unique(['user_id', 'service_offering_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE saved_providers ADD CONSTRAINT saved_providers_check_1 CHECK (num_nonnulls(professional_id, facility_id, service_offering_id) = 1)");
        }

        Schema::create('review_aspects', function (Blueprint $table) {
            $table->foreignUuid('review_id')->constrained('reviews')->restrictOnDelete();
            $table->string('aspect_code', 32);
            $table->smallInteger('rating');
            $table->primary(['review_id', 'aspect_code']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE review_aspects ADD CONSTRAINT review_aspects_aspect_code_enum CHECK (aspect_code IN ('wait_time', 'explanation', 'friendliness', 'value_for_money', 'cleanliness', 'staff'))");
            DB::statement("ALTER TABLE review_aspects ADD CONSTRAINT review_aspects_check_1 CHECK (rating between 1 and 5)");
        }

        Schema::create('promotion_redemptions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('promotion_id')->constrained('promotions')->restrictOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('order_id')->nullable()->constrained('access_orders')->restrictOnDelete();
            $table->foreignUuid('booking_id')->nullable()->constrained('bookings')->restrictOnDelete();
            $table->bigInteger('discount_minor');
            $table->char('currency', 3);
            $table->timestampTz('redeemed_at');
            $table->timestampTz('reversed_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->unique(['promotion_id', 'order_id']);
            $table->unique(['promotion_id', 'booking_id']);
            $table->index(['promotion_id', 'user_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE promotion_redemptions ADD CONSTRAINT promotion_redemptions_check_1 CHECK (num_nonnulls(order_id, booking_id) = 1)");
        }

        Schema::create('order_prescriptions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained('access_orders')->restrictOnDelete();
            $table->foreignUuid('prescription_id')->nullable()->constrained('prescriptions')->restrictOnDelete();
            $table->foreignUuid('document_id')->nullable()->constrained('documents')->restrictOnDelete();
            $table->string('status', 16)->default('pending');
            $table->foreignUuid('checked_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('checked_at')->nullable();
            $table->string('reject_reason_code', 64)->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['order_id']);
            $table->index(['status', 'created_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE order_prescriptions ADD CONSTRAINT order_prescriptions_status_enum CHECK (status IN ('pending', 'accepted', 'rejected'))");
            DB::statement("ALTER TABLE order_prescriptions ADD CONSTRAINT order_prescriptions_check_1 CHECK (num_nonnulls(prescription_id, document_id) = 1)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_prescriptions');
        Schema::dropIfExists('promotion_redemptions');
        Schema::dropIfExists('review_aspects');
        Schema::dropIfExists('saved_providers');
        Schema::dropIfExists('facility_media');
        Schema::dropIfExists('facility_amenities');
        Schema::dropIfExists('facility_hours');
        Schema::dropIfExists('professional_achievements');
        Schema::dropIfExists('notification_deliveries');
        Schema::dropIfExists('webhook_deliveries');
        Schema::dropIfExists('outbox_events');
        Schema::dropIfExists('webhook_subscriptions');
        Schema::dropIfExists('workflow_steps');
        Schema::dropIfExists('workflow_instances');
        Schema::dropIfExists('document_records');
        Schema::dropIfExists('job_openings');
        Schema::dropIfExists('seo_metadata');
        Schema::dropIfExists('featured_content');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('announcements');
    }
};
