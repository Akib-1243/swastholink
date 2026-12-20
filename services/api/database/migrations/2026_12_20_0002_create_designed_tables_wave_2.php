<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Wave 2 of the tables designed in docs/database/data-dictionary.json.
 *
 * 20 tables: fleet_vehicles, response_assignments, response_incidents, prehospital_records, medical_transfers, medical_transport_trips, medical_handovers, coverage_areas, readiness_checks, listings, fulfillment_events, promotions, service_prices, estimates, estimate_items, charges, refunds, insurers, insurance_coverages, claims.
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
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE EXTENSION IF NOT EXISTS btree_gist');
        }

        Schema::create('fleet_vehicles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->string('vehicle_code', 32);
            $table->string('registration_number', 32);
            $table->string('vehicle_type', 16);
            $table->date('license_expires_on')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['registration_number']);
            $table->unique(['workspace_id', 'vehicle_code']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE fleet_vehicles ADD CONSTRAINT fleet_vehicles_vehicle_type_enum CHECK (vehicle_type IN ('basic', 'advanced', 'icu', 'neonatal', 'freezer'))");
            DB::statement("ALTER TABLE fleet_vehicles ADD CONSTRAINT fleet_vehicles_status_enum CHECK (status IN ('ready', 'on_trip', 'maintenance', 'retired'))");
        }

        Schema::create('response_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('response_id')->constrained('active_responses')->restrictOnDelete();
            $table->foreignUuid('responder_id')->constrained('responders')->restrictOnDelete();
            $table->foreignUuid('vehicle_id')->nullable()->constrained('fleet_vehicles')->restrictOnDelete();
            $table->foreignUuid('assigned_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('assigned_at');
            $table->timestampTz('accepted_at')->nullable();
            $table->timestampTz('released_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['assigned_by']);
            $table->index(['responder_id']);
            $table->index(['response_id']);
            $table->index(['vehicle_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE response_assignments ADD CONSTRAINT response_assignments_status_enum CHECK (status IN ('assigned', 'accepted', 'declined', 'released'))");
            DB::statement("ALTER TABLE response_assignments ADD CONSTRAINT response_assignments_check_1 CHECK ((status = 'released') = (released_at is not null))");
            DB::statement("CREATE UNIQUE INDEX response_assignments_responder_id_uniq ON response_assignments (responder_id) WHERE status in ('assigned', 'accepted')");
        }

        Schema::create('response_incidents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('response_id')->constrained('active_responses')->restrictOnDelete();
            $table->foreignUuid('incident_id')->nullable()->constrained('incidents')->restrictOnDelete();
            $table->string('event_type', 64);
            $table->text('details')->nullable();
            $table->foreignUuid('reported_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('occurred_at');
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['incident_id']);
            $table->index(['reported_by']);
            $table->index(['response_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE response_incidents ADD CONSTRAINT response_incidents_status_enum CHECK (status IN ('open', 'resolved'))");
        }

        Schema::create('prehospital_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('record_id')->constrained('patient_records')->restrictOnDelete();
            $table->foreignUuid('response_id')->constrained('active_responses')->restrictOnDelete();
            $table->foreignUuid('author_id')->constrained('users')->restrictOnDelete();
            $table->text('findings');
            $table->text('treatment')->nullable();
            $table->timestampsTz();
            $table->unique(['record_id']);
            $table->index(['author_id']);
            $table->index(['response_id']);
        });

        Schema::create('medical_transfers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('response_id')->nullable()->constrained('active_responses')->restrictOnDelete();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('requested_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('origin_facility_id')->nullable()->constrained('healthcare_facilities')->restrictOnDelete();
            $table->foreignUuid('destination_facility_id')->constrained('healthcare_facilities')->restrictOnDelete();
            $table->foreignUuid('stay_id')->nullable()->constrained('inpatient_stays')->restrictOnDelete();
            $table->string('urgency', 16);
            $table->foreignUuid('accepted_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('accepted_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['accepted_by']);
            $table->index(['destination_facility_id']);
            $table->index(['origin_facility_id']);
            $table->index(['patient_id']);
            $table->index(['requested_by']);
            $table->index(['response_id']);
            $table->index(['stay_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE medical_transfers ADD CONSTRAINT medical_transfers_urgency_enum CHECK (urgency IN ('planned', 'urgent', 'emergency'))");
            DB::statement("ALTER TABLE medical_transfers ADD CONSTRAINT medical_transfers_status_enum CHECK (status IN ('requested', 'accepted', 'in_transit', 'completed', 'declined', 'cancelled'))");
            DB::statement("ALTER TABLE medical_transfers ADD CONSTRAINT medical_transfers_check_1 CHECK (origin_facility_id <> destination_facility_id)");
            DB::statement("ALTER TABLE medical_transfers ADD CONSTRAINT medical_transfers_check_2 CHECK ((accepted_at is null) = (accepted_by is null))");
        }

        Schema::create('medical_transport_trips', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('transfer_id')->nullable()->constrained('medical_transfers')->restrictOnDelete();
            $table->foreignUuid('response_id')->nullable()->constrained('active_responses')->restrictOnDelete();
            $table->foreignUuid('vehicle_id')->constrained('fleet_vehicles')->restrictOnDelete();
            $table->timestampTz('departure_at')->nullable();
            $table->timestampTz('arrival_at')->nullable();
            $table->decimal('distance_km', 18, 6)->nullable();
            $table->bigInteger('fare_minor')->nullable();
            $table->char('currency', 3)->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['response_id']);
            $table->index(['transfer_id']);
            $table->index(['vehicle_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE medical_transport_trips ADD CONSTRAINT medical_transport_trips_status_enum CHECK (status IN ('planned', 'moving', 'arrived', 'cancelled'))");
            DB::statement("ALTER TABLE medical_transport_trips ADD CONSTRAINT medical_transport_trips_check_1 CHECK (num_nonnulls(transfer_id,response_id) >= 1 and (fare_minor is null) = (currency is null))");
            DB::statement("ALTER TABLE medical_transport_trips ADD CONSTRAINT medical_transport_trips_check_2 CHECK (arrival_at >= departure_at)");
            DB::statement("CREATE UNIQUE INDEX medical_transport_trips_vehicle_id_uniq ON medical_transport_trips (vehicle_id) WHERE status = 'moving'");
        }

        Schema::create('medical_handovers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('transfer_id')->nullable()->constrained('medical_transfers')->restrictOnDelete();
            $table->foreignUuid('response_id')->nullable()->constrained('active_responses')->restrictOnDelete();
            $table->foreignUuid('handed_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('receiving_user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignUuid('summary_record_id')->nullable()->constrained('patient_records')->restrictOnDelete();
            $table->foreignUuid('document_id')->nullable()->constrained('documents')->restrictOnDelete();
            $table->timestampTz('offered_at');
            $table->timestampTz('accepted_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['document_id']);
            $table->index(['handed_by']);
            $table->index(['receiving_user_id']);
            $table->index(['response_id']);
            $table->index(['summary_record_id']);
            $table->index(['transfer_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE medical_handovers ADD CONSTRAINT medical_handovers_status_enum CHECK (status IN ('offered', 'accepted', 'refused'))");
            DB::statement("ALTER TABLE medical_handovers ADD CONSTRAINT medical_handovers_check_1 CHECK (num_nonnulls(transfer_id,response_id) >= 1 and (status = 'accepted') = (accepted_at is not null))");
            DB::statement("ALTER TABLE medical_handovers ADD CONSTRAINT medical_handovers_check_2 CHECK (status <> 'accepted' or receiving_user_id is not null)");
        }

        Schema::create('coverage_areas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('area_id')->constrained('administrative_areas')->restrictOnDelete();
            $table->string('hours_text', 120)->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['workspace_id', 'area_id']);
            $table->index(['area_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE coverage_areas ADD CONSTRAINT coverage_areas_status_enum CHECK (status IN ('active', 'paused'))");
        }

        Schema::create('readiness_checks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('vehicle_id')->nullable()->constrained('fleet_vehicles')->restrictOnDelete();
            $table->foreignUuid('checked_by')->constrained('users')->restrictOnDelete();
            $table->jsonb('checklist');
            $table->string('outcome', 16);
            $table->timestampTz('checked_at');
            $table->timestampsTz();
            $table->index(['checked_by']);
            $table->index(['vehicle_id', 'checked_at']);
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE readiness_checks ADD CONSTRAINT readiness_checks_outcome_enum CHECK (outcome IN ('ready', 'limited', 'not_ready'))");
        }

        Schema::create('listings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('service_offering_id')->nullable()->constrained('service_offerings')->restrictOnDelete();
            $table->foreignUuid('test_offering_id')->nullable()->constrained('test_offerings')->restrictOnDelete();
            $table->foreignUuid('package_id')->nullable()->constrained('healthcare_packages')->restrictOnDelete();
            $table->string('title', 200);
            $table->string('slug', 190);
            $table->text('summary')->nullable();
            $table->string('publication_status', 16);
            $table->timestampTz('published_at')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['slug']);
            $table->index(['package_id']);
            $table->index(['service_offering_id']);
            $table->index(['test_offering_id']);
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE listings ADD CONSTRAINT listings_publication_status_enum CHECK (publication_status IN ('draft', 'published', 'suspended'))");
            DB::statement("ALTER TABLE listings ADD CONSTRAINT listings_check_1 CHECK (num_nonnulls(service_offering_id,test_offering_id,package_id) = 1)");
        }

        Schema::create('fulfillment_events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_item_id')->constrained('access_order_items')->restrictOnDelete();
            $table->string('event_type', 16);
            $table->text('note')->nullable();
            $table->foreignUuid('actor_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('occurred_at');
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['actor_id']);
            $table->index(['order_item_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE fulfillment_events ADD CONSTRAINT fulfillment_events_event_type_enum CHECK (event_type IN ('accepted', 'started', 'completed', 'failed', 'cancelled'))");
            DB::statement("CREATE TRIGGER preserve_fulfillment_events BEFORE UPDATE OR DELETE ON fulfillment_events FOR EACH ROW EXECUTE FUNCTION reject_evidence_change()");
        }

        Schema::create('promotions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->string('code', 32);
            $table->string('title', 150);
            $table->string('discount_kind', 16);
            $table->decimal('percent_off', 18, 6)->nullable();
            $table->bigInteger('amount_minor')->nullable();
            $table->char('currency', 3)->nullable();
            $table->timestampTz('starts_at');
            $table->timestampTz('ends_at');
            $table->integer('usage_limit')->nullable();
            $table->integer('used_count')->default(0);
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['workspace_id', 'code']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE promotions ADD CONSTRAINT promotions_discount_kind_enum CHECK (discount_kind IN ('percent', 'amount'))");
            DB::statement("ALTER TABLE promotions ADD CONSTRAINT promotions_status_enum CHECK (status IN ('draft', 'active', 'paused', 'ended'))");
            DB::statement("ALTER TABLE promotions ADD CONSTRAINT promotions_check_1 CHECK (ends_at > starts_at and used_count >= 0)");
            DB::statement("ALTER TABLE promotions ADD CONSTRAINT promotions_check_2 CHECK (used_count <= usage_limit)");
            DB::statement("ALTER TABLE promotions ADD CONSTRAINT promotions_check_3 CHECK ((discount_kind = 'percent') = (percent_off is not null) and (discount_kind = 'amount') = (amount_minor is not null) and (amount_minor is null) = (currency is null))");
            DB::statement("ALTER TABLE promotions ADD CONSTRAINT promotions_check_4 CHECK (percent_off > 0 and percent_off <= 100)");
        }

        Schema::create('service_prices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('service_offering_id')->nullable()->constrained('service_offerings')->restrictOnDelete();
            $table->foreignUuid('test_offering_id')->nullable()->constrained('test_offerings')->restrictOnDelete();
            $table->foreignUuid('package_id')->nullable()->constrained('healthcare_packages')->restrictOnDelete();
            $table->bigInteger('amount_minor');
            $table->char('currency', 3);
            $table->timestampTz('effective_from');
            $table->timestampTz('effective_until')->nullable();
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('product_id')->nullable()->constrained('products')->restrictOnDelete();
            $table->timestampsTz();
            $table->index(['created_by']);
            $table->index(['package_id']);
            $table->index(['service_offering_id']);
            $table->index(['test_offering_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE service_prices ADD CONSTRAINT service_prices_check_1 CHECK (num_nonnulls(service_offering_id,test_offering_id,package_id) = 1)");
            DB::statement("ALTER TABLE service_prices ADD CONSTRAINT service_prices_check_2 CHECK (effective_until >= effective_from)");
            DB::statement("ALTER TABLE service_prices ADD CONSTRAINT service_prices_check_3 CHECK (num_nonnulls(service_offering_id, test_offering_id, package_id, product_id) = 1)");
            // No overlapping times (effective_from, effective_until) for the same COALESCE(service_offering_id, test_offering_id, package_id)
            DB::statement("ALTER TABLE service_prices ADD CONSTRAINT service_prices_no_overlap EXCLUDE USING gist ((COALESCE(service_offering_id::text, test_offering_id::text, package_id::text)) WITH =, tstzrange(effective_from, effective_until) WITH &&)");
        }

        Schema::create('estimates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->string('estimate_number', 32);
            $table->char('currency', 3);
            $table->bigInteger('total_minor');
            $table->timestampTz('expires_at')->nullable();
            $table->string('status', 16);
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['workspace_id', 'estimate_number']);
            $table->index(['created_by']);
            $table->index(['patient_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE estimates ADD CONSTRAINT estimates_status_enum CHECK (status IN ('draft', 'sent', 'accepted', 'declined', 'expired'))");
        }

        Schema::create('estimate_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('estimate_id')->constrained('estimates')->restrictOnDelete();
            $table->string('description', 255);
            $table->decimal('quantity', 18, 6);
            $table->bigInteger('unit_minor');
            $table->bigInteger('tax_minor');
            $table->bigInteger('line_minor');
            $table->timestampsTz();
            $table->index(['estimate_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE estimate_items ADD CONSTRAINT estimate_items_check_1 CHECK (quantity > 0)");
        }

        Schema::create('charges', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('billing_account_id')->constrained('billing_accounts')->restrictOnDelete();
            $table->foreignUuid('encounter_id')->nullable()->constrained('encounters')->restrictOnDelete();
            $table->foreignUuid('stay_id')->nullable()->constrained('inpatient_stays')->restrictOnDelete();
            $table->foreignUuid('order_item_id')->nullable()->constrained('access_order_items')->restrictOnDelete();
            $table->foreignUuid('diagnostic_order_item_id')->nullable()->constrained('diagnostic_order_items')->restrictOnDelete();
            $table->foreignUuid('dispense_id')->nullable()->constrained('medication_dispenses')->restrictOnDelete();
            $table->string('description', 255);
            $table->decimal('quantity', 18, 6);
            $table->bigInteger('unit_minor');
            $table->bigInteger('amount_minor');
            $table->char('currency', 3);
            $table->timestampTz('charged_at');
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->string('status', 16);
            $table->string('void_reason_code', 64)->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['id', 'currency']);
            $table->index(['billing_account_id']);
            $table->index(['created_by']);
            $table->index(['diagnostic_order_item_id']);
            $table->index(['dispense_id']);
            $table->index(['encounter_id']);
            $table->index(['order_item_id']);
            $table->index(['patient_id']);
            $table->index(['stay_id']);
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS billing_accounts_id_patient_id_workspace_id_currency_key ON billing_accounts (id, patient_id, workspace_id, currency)");
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS billing_accounts_id_patient_id_workspace_id_currency_key ON billing_accounts (id, patient_id, workspace_id, currency)");
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE charges ADD CONSTRAINT charges_status_enum CHECK (status IN ('open', 'invoiced', 'voided'))");
            DB::statement("ALTER TABLE charges ADD CONSTRAINT charges_check_1 CHECK (quantity > 0 and num_nonnulls(order_item_id,diagnostic_order_item_id,dispense_id) <= 1)");
            DB::statement("ALTER TABLE charges ADD CONSTRAINT charges_check_2 CHECK (status <> 'voided' or void_reason_code is not null)");
            DB::statement("CREATE UNIQUE INDEX charges_diagnostic_order_item_id_uniq ON charges (diagnostic_order_item_id) WHERE (diagnostic_order_item_id IS NOT NULL) AND (status <> 'voided')");
            DB::statement("CREATE UNIQUE INDEX charges_dispense_id_uniq ON charges (dispense_id) WHERE (dispense_id IS NOT NULL) AND (status <> 'voided')");
            DB::statement("CREATE UNIQUE INDEX charges_order_item_id_uniq ON charges (order_item_id) WHERE (order_item_id IS NOT NULL) AND (status <> 'voided')");
            DB::statement("ALTER TABLE charges ADD CONSTRAINT charges_billing_account_id_patient_id_workspace_id_currency_fkey FOREIGN KEY (billing_account_id, patient_id, workspace_id, currency) REFERENCES billing_accounts (id, patient_id, workspace_id, currency) ON DELETE RESTRICT");
        }

        Schema::create('refunds', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('payment_id')->constrained('payments')->restrictOnDelete();
            $table->char('currency', 3);
            $table->bigInteger('amount_minor');
            $table->string('reason_code', 64);
            $table->foreignUuid('requested_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('approved_at')->nullable();
            $table->string('gateway_ref', 190)->nullable();
            $table->string('idempotency_key', 128);
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['idempotency_key']);
            $table->index(['approved_by']);
            $table->index(['payment_id']);
            $table->index(['requested_by']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS payments_id_currency_key ON payments (id, currency)");
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS payments_id_currency_key ON payments (id, currency)");
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE refunds ADD CONSTRAINT refunds_status_enum CHECK (status IN ('requested', 'approved', 'declined', 'processing', 'succeeded', 'failed'))");
            DB::statement("ALTER TABLE refunds ADD CONSTRAINT refunds_check_1 CHECK (amount_minor > 0 and approved_by <> requested_by)");
            DB::statement("ALTER TABLE refunds ADD CONSTRAINT refunds_check_2 CHECK (status not in ('approved','processing','succeeded') or (approved_by is not null and approved_at is not null))");
            DB::statement("ALTER TABLE refunds ADD CONSTRAINT refunds_payment_id_currency_fkey FOREIGN KEY (payment_id, currency) REFERENCES payments (id, currency) ON DELETE RESTRICT");
        }

        Schema::create('insurers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->constrained('organizations')->restrictOnDelete();
            $table->string('insurer_code', 64);
            $table->string('status', 16);
            $table->string('claims_phone_e164', 16)->nullable();
            $table->string('website_url', 500)->nullable();
            $table->boolean('cashless_supported')->default(false);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['insurer_code']);
            $table->unique(['organization_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE insurers ADD CONSTRAINT insurers_status_enum CHECK (status IN ('active', 'inactive'))");
        }

        Schema::create('insurance_coverages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('insurer_id')->constrained('insurers')->restrictOnDelete();
            $table->string('plan_name', 200)->nullable();
            $table->text('member_reference_encrypted');
            $table->char('member_reference_digest', 64);
            $table->date('valid_from');
            $table->date('valid_until')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['insurer_id', 'member_reference_digest', 'patient_id']);
            $table->index(['patient_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE insurance_coverages ADD CONSTRAINT insurance_coverages_status_enum CHECK (status IN ('unverified', 'active', 'ended'))");
            DB::statement("ALTER TABLE insurance_coverages ADD CONSTRAINT insurance_coverages_check_1 CHECK (valid_until >= valid_from)");
        }

        Schema::create('claims', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('coverage_id')->constrained('insurance_coverages')->restrictOnDelete();
            $table->foreignUuid('invoice_id')->constrained('invoices')->restrictOnDelete();
            $table->string('claim_number', 32);
            $table->char('currency', 3);
            $table->bigInteger('claimed_minor');
            $table->bigInteger('approved_minor')->nullable();
            $table->timestampTz('submitted_at')->nullable();
            $table->timestampTz('decided_at')->nullable();
            $table->foreignUuid('decided_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('status', 16);
            $table->string('rejection_code', 64)->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['claim_number']);
            $table->unique(['id', 'currency']);
            $table->index(['coverage_id']);
            $table->index(['decided_by']);
            $table->index(['invoice_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS invoices_id_currency_key ON invoices (id, currency)");
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS invoices_id_currency_key ON invoices (id, currency)");
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE claims ADD CONSTRAINT claims_status_enum CHECK (status IN ('draft', 'submitted', 'in_review', 'approved', 'part_approved', 'rejected', 'paid'))");
            DB::statement("ALTER TABLE claims ADD CONSTRAINT claims_check_1 CHECK (approved_minor <= claimed_minor)");
            DB::statement("ALTER TABLE claims ADD CONSTRAINT claims_check_2 CHECK (status = 'draft' or submitted_at is not null)");
            DB::statement("CREATE UNIQUE INDEX claims_coverage_id_invoice_id_uniq ON claims (coverage_id, invoice_id) WHERE status <> 'rejected'");
            DB::statement("ALTER TABLE claims ADD CONSTRAINT claims_invoice_id_currency_fkey FOREIGN KEY (invoice_id, currency) REFERENCES invoices (id, currency) ON DELETE RESTRICT");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('claims');
        Schema::dropIfExists('insurance_coverages');
        Schema::dropIfExists('insurers');
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('charges');
        Schema::dropIfExists('estimate_items');
        Schema::dropIfExists('estimates');
        Schema::dropIfExists('service_prices');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('fulfillment_events');
        Schema::dropIfExists('listings');
        Schema::dropIfExists('readiness_checks');
        Schema::dropIfExists('coverage_areas');
        Schema::dropIfExists('medical_handovers');
        Schema::dropIfExists('medical_transport_trips');
        Schema::dropIfExists('medical_transfers');
        Schema::dropIfExists('prehospital_records');
        Schema::dropIfExists('response_incidents');
        Schema::dropIfExists('response_assignments');
        Schema::dropIfExists('fleet_vehicles');
    }
};
