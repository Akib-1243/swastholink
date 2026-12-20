<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Brings the tables that existed before the ecosystem review up to the design
 * in docs/database/DATABASE_SCHEMA.md.
 *
 * - Adds every designed column that is missing. A column the design marks NOT
 *   NULL without a default is added as nullable, because the code that writes
 *   these tables today does not fill it yet; tighten it when the module is
 *   rebuilt. Columns the design renames are added beside the old ones, which
 *   stay until their module moves over.
 * - Postgres only: foreign keys and allowed-value checks for the new columns,
 *   array columns, timestamp -> timestamptz, and the nullability and length the
 *   design relaxes. SQLite, used by the test suite, keeps plain columns.
 * - The PostGIS `geo` columns wait for the owner's PostGIS decision.
 *
 * Every step checks first, so the migration can run on a database that
 * already has part of it.
 */
return new class extends Migration
{
    /** @var array<string, list<string>> */
    private const ADDED = [
        'access_order_items' => ['service_offering_id', 'test_offering_id', 'package_id', 'unit_minor', 'discount_minor', 'product_id'],
        'access_orders' => ['order_number', 'ordered_by', 'cancelled_at', 'fulfilment_mode', 'delivery_address_id', 'window_starts_at', 'window_ends_at', 'contact_phone_e164'],
        'ai_governance_reviews' => ['evidence_document_id', 'comment', 'valid_until'],
        'ai_outputs' => ['output_document_id', 'safety_outcome'],
        'ai_requests' => ['workspace_id', 'conversation_id', 'consent_id', 'prompt_version', 'idempotency_key', 'error_code', 'version'],
        'ai_reviews' => ['comment'],
        'ai_settings' => ['workspace_id', 'daily_limit'],
        'ai_workflows' => ['workspace_id', 'release', 'approved_by', 'status', 'version'],
        'allergies' => ['category', 'severity', 'onset_on', 'verification_status', 'recorded_by', 'version'],
        'appointments' => ['consultation_fee_id'],
        'audit_checkpoints' => ['format'],
        'beds' => ['bed_type', 'label'],
        'billing_accounts' => ['status'],
        'bookings' => ['availability_id', 'order_item_id', 'booked_by', 'cancelled_at'],
        'care_transitions' => ['handover_document_id'],
        'care_visits' => ['address_id'],
        'caregiver_assignments' => ['relationship_id'],
        'clinical_notes' => ['note_type', 'author_id', 'status', 'signed_at', 'amends_id', 'version'],
        'conditions' => ['category', 'severity', 'verification_status', 'recorded_by', 'note_encrypted', 'version'],
        'consent_events' => ['reason_code'],
        'consent_grants' => ['consent_version_id', 'capture_method', 'relationship_id', 'recorded_by', 'signer_name'],
        'consultations' => ['started_at', 'ended_at', 'follow_up_on'],
        'corrective_actions' => ['assessment_id'],
        'departments' => ['facility_id', 'specialty_id', 'description', 'phone_e164', 'location_label'],
        'devices' => ['platform', 'push_token_encrypted'],
        'diagnostic_orders' => ['record_id', 'encounter_id', 'requested_by', 'order_number', 'ordered_at'],
        'diagnostic_reports' => ['order_id', 'revision_note', 'performed_by', 'verified_by', 'verified_at', 'document_id'],
        'diagnostic_result_items' => ['order_item_id'],
        'encounters' => ['professional_id', 'department_id', 'status', 'started_at', 'reason_text_encrypted', 'version'],
        'health_measurements' => ['source_id'],
        'healthcare_facilities' => ['latitude', 'longitude', 'dghs_facility_code', 'license_number', 'license_expires_on'],
        'healthcare_organizations' => ['dghs_registration_number', 'drug_license_number', 'ambulance_available'],
        'healthcare_packages' => ['summary', 'description', 'cover_media_id', 'compare_at_minor', 'gender_rule', 'age_min_years', 'age_max_years', 'validity_days', 'home_collection'],
        'home_care_plans' => ['address_id'],
        'invoice_items' => ['charge_id', 'position', 'unit_minor', 'discount_minor', 'tax_rate_id', 'line_minor'],
        'invoices' => ['order_id', 'invoice_type', 'corrects_invoice_id', 'subtotal_minor', 'discount_minor', 'tax_minor', 'voided_at'],
        'legal_holds' => ['patient_id', 'record_id', 'workspace_id', 'reason_code', 'reference', 'placed_by', 'starts_at', 'released_by', 'version'],
        'medication_administrations' => ['stay_id'],
        'medication_reconciliations' => ['version'],
        'membership_invitations' => ['role_id'],
        'memberships' => ['department_id', 'job_title'],
        'message_attachments' => ['document_id'],
        'organizations' => ['legal_name', 'registration_number', 'trade_license_number', 'established_year', 'phone_e164', 'email', 'website_url', 'area_id', 'address_line'],
        'patients' => ['name_en', 'name_bn', 'birth_date_estimated', 'phone_e164', 'merged_into_patient_id', 'marital_status', 'occupation'],
        'payment_provider_events' => ['gateway', 'event_ref', 'signature_valid', 'payload_digest', 'processed_outcome'],
        'payments' => ['method', 'gateway', 'gateway_ref', 'receipt_number', 'received_by', 'paid_at'],
        'prescriptions' => ['encounter_id', 'prescriber_id', 'prescription_number', 'status', 'issued_at', 'cancelled_at', 'cancel_reason_code', 'replaces_id', 'version'],
        'professional_credentials' => ['issuing_country', 'issued_on'],
        'professionals' => ['registration_public'],
        'provider_profiles' => ['logo_document_id', 'cover_document_id', 'logo_media_id', 'cover_media_id'],
        'reviews' => ['display_anonymous', 'professional_id', 'facility_id', 'service_offering_id'],
        'service_catalog' => ['icon_key'],
        'service_offerings' => ['facility_id', 'professional_id', 'description', 'duration_minutes', 'delivery', 'publication_status'],
        'tax_rates' => ['code', 'rate_percent', 'effective_from', 'effective_until', 'status'],
        'test_catalog' => ['loinc_code', 'is_imaging', 'preparation_text'],
        'users' => ['phone_e164', 'phone_verified_at', 'preferred_locale', 'version'],
        'verification_requests' => ['patient_relationship_id', 'subject_kind', 'professional_id', 'facility_id', 'submitted_at', 'expires_on', 'reviewer_note_encrypted'],
        'workspaces' => ['workspace_type', 'version'],
    ];

    public function up(): void
    {
        Schema::table('access_order_items', function (Blueprint $table): void {
            if (! Schema::hasColumn('access_order_items', 'service_offering_id')) {
                $table->uuid('service_offering_id')->nullable();
            }
            if (! Schema::hasColumn('access_order_items', 'test_offering_id')) {
                $table->uuid('test_offering_id')->nullable();
            }
            if (! Schema::hasColumn('access_order_items', 'package_id')) {
                $table->uuid('package_id')->nullable();
            }
            if (! Schema::hasColumn('access_order_items', 'unit_minor')) {
                $table->bigInteger('unit_minor')->nullable();
            }
            if (! Schema::hasColumn('access_order_items', 'discount_minor')) {
                $table->bigInteger('discount_minor')->nullable();
            }
            if (! Schema::hasColumn('access_order_items', 'product_id')) {
                $table->uuid('product_id')->nullable();
            }
        });

        Schema::table('access_orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('access_orders', 'order_number')) {
                $table->string('order_number', 32)->nullable();
            }
            if (! Schema::hasColumn('access_orders', 'ordered_by')) {
                $table->uuid('ordered_by')->nullable();
            }
            if (! Schema::hasColumn('access_orders', 'cancelled_at')) {
                $table->timestampTz('cancelled_at')->nullable();
            }
            if (! Schema::hasColumn('access_orders', 'fulfilment_mode')) {
                $table->string('fulfilment_mode', 16)->default('on_site');
            }
            if (! Schema::hasColumn('access_orders', 'delivery_address_id')) {
                $table->uuid('delivery_address_id')->nullable();
            }
            if (! Schema::hasColumn('access_orders', 'window_starts_at')) {
                $table->timestampTz('window_starts_at')->nullable();
            }
            if (! Schema::hasColumn('access_orders', 'window_ends_at')) {
                $table->timestampTz('window_ends_at')->nullable();
            }
            if (! Schema::hasColumn('access_orders', 'contact_phone_e164')) {
                $table->string('contact_phone_e164', 16)->nullable();
            }
        });

        Schema::table('ai_governance_reviews', function (Blueprint $table): void {
            if (! Schema::hasColumn('ai_governance_reviews', 'evidence_document_id')) {
                $table->uuid('evidence_document_id')->nullable();
            }
            if (! Schema::hasColumn('ai_governance_reviews', 'comment')) {
                $table->text('comment')->nullable();
            }
            if (! Schema::hasColumn('ai_governance_reviews', 'valid_until')) {
                $table->date('valid_until')->nullable();
            }
        });

        Schema::table('ai_outputs', function (Blueprint $table): void {
            if (! Schema::hasColumn('ai_outputs', 'output_document_id')) {
                $table->uuid('output_document_id')->nullable();
            }
            if (! Schema::hasColumn('ai_outputs', 'safety_outcome')) {
                $table->string('safety_outcome', 16)->nullable();
            }
        });

        Schema::table('ai_requests', function (Blueprint $table): void {
            if (! Schema::hasColumn('ai_requests', 'workspace_id')) {
                $table->uuid('workspace_id')->nullable();
            }
            if (! Schema::hasColumn('ai_requests', 'conversation_id')) {
                $table->uuid('conversation_id')->nullable();
            }
            if (! Schema::hasColumn('ai_requests', 'consent_id')) {
                $table->uuid('consent_id')->nullable();
            }
            if (! Schema::hasColumn('ai_requests', 'prompt_version')) {
                $table->string('prompt_version', 32)->nullable();
            }
            if (! Schema::hasColumn('ai_requests', 'idempotency_key')) {
                $table->string('idempotency_key', 128)->nullable();
            }
            if (! Schema::hasColumn('ai_requests', 'error_code')) {
                $table->string('error_code', 64)->nullable();
            }
            if (! Schema::hasColumn('ai_requests', 'version')) {
                $table->integer('version')->default(1);
            }
        });

        Schema::table('ai_reviews', function (Blueprint $table): void {
            if (! Schema::hasColumn('ai_reviews', 'comment')) {
                $table->text('comment')->nullable();
            }
        });

        Schema::table('ai_settings', function (Blueprint $table): void {
            if (! Schema::hasColumn('ai_settings', 'workspace_id')) {
                $table->uuid('workspace_id')->nullable();
            }
            if (! Schema::hasColumn('ai_settings', 'daily_limit')) {
                $table->integer('daily_limit')->nullable();
            }
        });

        Schema::table('ai_workflows', function (Blueprint $table): void {
            if (! Schema::hasColumn('ai_workflows', 'workspace_id')) {
                $table->uuid('workspace_id')->nullable();
            }
            if (! Schema::hasColumn('ai_workflows', 'release')) {
                $table->string('release', 32)->nullable();
            }
            if (! Schema::hasColumn('ai_workflows', 'approved_by')) {
                $table->uuid('approved_by')->nullable();
            }
            if (! Schema::hasColumn('ai_workflows', 'status')) {
                $table->string('status', 16)->nullable();
            }
            if (! Schema::hasColumn('ai_workflows', 'version')) {
                $table->integer('version')->default(1);
            }
        });

        Schema::table('allergies', function (Blueprint $table): void {
            if (! Schema::hasColumn('allergies', 'category')) {
                $table->string('category', 16)->nullable();
            }
            if (! Schema::hasColumn('allergies', 'severity')) {
                $table->string('severity', 16)->nullable();
            }
            if (! Schema::hasColumn('allergies', 'onset_on')) {
                $table->date('onset_on')->nullable();
            }
            if (! Schema::hasColumn('allergies', 'verification_status')) {
                $table->string('verification_status', 16)->default('unconfirmed');
            }
            if (! Schema::hasColumn('allergies', 'recorded_by')) {
                $table->uuid('recorded_by')->nullable();
            }
            if (! Schema::hasColumn('allergies', 'version')) {
                $table->integer('version')->default(1);
            }
        });

        Schema::table('appointments', function (Blueprint $table): void {
            if (! Schema::hasColumn('appointments', 'consultation_fee_id')) {
                $table->uuid('consultation_fee_id')->nullable();
            }
        });

        Schema::table('audit_checkpoints', function (Blueprint $table): void {
            if (! Schema::hasColumn('audit_checkpoints', 'format')) {
                $table->smallInteger('format')->default(2);
            }
        });

        Schema::table('beds', function (Blueprint $table): void {
            if (! Schema::hasColumn('beds', 'bed_type')) {
                $table->string('bed_type', 16)->default('general');
            }
            if (! Schema::hasColumn('beds', 'label')) {
                $table->string('label', 64)->nullable();
            }
        });

        Schema::table('billing_accounts', function (Blueprint $table): void {
            if (! Schema::hasColumn('billing_accounts', 'status')) {
                $table->string('status', 16)->nullable();
            }
        });

        Schema::table('bookings', function (Blueprint $table): void {
            if (! Schema::hasColumn('bookings', 'availability_id')) {
                $table->uuid('availability_id')->nullable();
            }
            if (! Schema::hasColumn('bookings', 'order_item_id')) {
                $table->uuid('order_item_id')->nullable();
            }
            if (! Schema::hasColumn('bookings', 'booked_by')) {
                $table->uuid('booked_by')->nullable();
            }
            if (! Schema::hasColumn('bookings', 'cancelled_at')) {
                $table->timestampTz('cancelled_at')->nullable();
            }
        });

        Schema::table('care_transitions', function (Blueprint $table): void {
            if (! Schema::hasColumn('care_transitions', 'handover_document_id')) {
                $table->uuid('handover_document_id')->nullable();
            }
        });

        Schema::table('care_visits', function (Blueprint $table): void {
            if (! Schema::hasColumn('care_visits', 'address_id')) {
                $table->uuid('address_id')->nullable();
            }
        });

        Schema::table('caregiver_assignments', function (Blueprint $table): void {
            if (! Schema::hasColumn('caregiver_assignments', 'relationship_id')) {
                $table->uuid('relationship_id')->nullable();
            }
        });

        Schema::table('clinical_notes', function (Blueprint $table): void {
            if (! Schema::hasColumn('clinical_notes', 'note_type')) {
                $table->string('note_type', 32)->nullable();
            }
            if (! Schema::hasColumn('clinical_notes', 'author_id')) {
                $table->uuid('author_id')->nullable();
            }
            if (! Schema::hasColumn('clinical_notes', 'status')) {
                $table->string('status', 16)->default('draft');
            }
            if (! Schema::hasColumn('clinical_notes', 'signed_at')) {
                $table->timestampTz('signed_at')->nullable();
            }
            if (! Schema::hasColumn('clinical_notes', 'amends_id')) {
                $table->uuid('amends_id')->nullable();
            }
            if (! Schema::hasColumn('clinical_notes', 'version')) {
                $table->integer('version')->default(1);
            }
        });

        Schema::table('conditions', function (Blueprint $table): void {
            if (! Schema::hasColumn('conditions', 'category')) {
                $table->string('category', 16)->nullable();
            }
            if (! Schema::hasColumn('conditions', 'severity')) {
                $table->string('severity', 16)->nullable();
            }
            if (! Schema::hasColumn('conditions', 'verification_status')) {
                $table->string('verification_status', 16)->default('provisional');
            }
            if (! Schema::hasColumn('conditions', 'recorded_by')) {
                $table->uuid('recorded_by')->nullable();
            }
            if (! Schema::hasColumn('conditions', 'note_encrypted')) {
                $table->text('note_encrypted')->nullable();
            }
            if (! Schema::hasColumn('conditions', 'version')) {
                $table->integer('version')->default(1);
            }
        });

        Schema::table('consent_events', function (Blueprint $table): void {
            if (! Schema::hasColumn('consent_events', 'reason_code')) {
                $table->string('reason_code', 64)->nullable();
            }
        });

        Schema::table('consent_grants', function (Blueprint $table): void {
            if (! Schema::hasColumn('consent_grants', 'consent_version_id')) {
                $table->uuid('consent_version_id')->nullable();
            }
            if (! Schema::hasColumn('consent_grants', 'capture_method')) {
                $table->string('capture_method', 16)->default('account');
            }
            if (! Schema::hasColumn('consent_grants', 'relationship_id')) {
                $table->uuid('relationship_id')->nullable();
            }
            if (! Schema::hasColumn('consent_grants', 'recorded_by')) {
                $table->uuid('recorded_by')->nullable();
            }
            if (! Schema::hasColumn('consent_grants', 'signer_name')) {
                $table->string('signer_name', 150)->nullable();
            }
        });

        Schema::table('consultations', function (Blueprint $table): void {
            if (! Schema::hasColumn('consultations', 'started_at')) {
                $table->timestampTz('started_at')->nullable();
            }
            if (! Schema::hasColumn('consultations', 'ended_at')) {
                $table->timestampTz('ended_at')->nullable();
            }
            if (! Schema::hasColumn('consultations', 'follow_up_on')) {
                $table->date('follow_up_on')->nullable();
            }
        });

        Schema::table('corrective_actions', function (Blueprint $table): void {
            if (! Schema::hasColumn('corrective_actions', 'assessment_id')) {
                $table->uuid('assessment_id')->nullable();
            }
        });

        Schema::table('departments', function (Blueprint $table): void {
            if (! Schema::hasColumn('departments', 'facility_id')) {
                $table->uuid('facility_id')->nullable();
            }
            if (! Schema::hasColumn('departments', 'specialty_id')) {
                $table->uuid('specialty_id')->nullable();
            }
            if (! Schema::hasColumn('departments', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('departments', 'phone_e164')) {
                $table->string('phone_e164', 16)->nullable();
            }
            if (! Schema::hasColumn('departments', 'location_label')) {
                $table->string('location_label', 100)->nullable();
            }
        });

        Schema::table('devices', function (Blueprint $table): void {
            if (! Schema::hasColumn('devices', 'platform')) {
                $table->string('platform', 16)->nullable();
            }
            if (! Schema::hasColumn('devices', 'push_token_encrypted')) {
                $table->text('push_token_encrypted')->nullable();
            }
        });

        Schema::table('diagnostic_orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('diagnostic_orders', 'record_id')) {
                $table->uuid('record_id')->nullable();
            }
            if (! Schema::hasColumn('diagnostic_orders', 'encounter_id')) {
                $table->uuid('encounter_id')->nullable();
            }
            if (! Schema::hasColumn('diagnostic_orders', 'requested_by')) {
                $table->uuid('requested_by')->nullable();
            }
            if (! Schema::hasColumn('diagnostic_orders', 'order_number')) {
                $table->string('order_number', 32)->nullable();
            }
            if (! Schema::hasColumn('diagnostic_orders', 'ordered_at')) {
                $table->timestampTz('ordered_at')->nullable();
            }
        });

        Schema::table('diagnostic_reports', function (Blueprint $table): void {
            if (! Schema::hasColumn('diagnostic_reports', 'order_id')) {
                $table->uuid('order_id')->nullable();
            }
            if (! Schema::hasColumn('diagnostic_reports', 'revision_note')) {
                $table->text('revision_note')->nullable();
            }
            if (! Schema::hasColumn('diagnostic_reports', 'performed_by')) {
                $table->uuid('performed_by')->nullable();
            }
            if (! Schema::hasColumn('diagnostic_reports', 'verified_by')) {
                $table->uuid('verified_by')->nullable();
            }
            if (! Schema::hasColumn('diagnostic_reports', 'verified_at')) {
                $table->timestampTz('verified_at')->nullable();
            }
            if (! Schema::hasColumn('diagnostic_reports', 'document_id')) {
                $table->uuid('document_id')->nullable();
            }
        });

        Schema::table('diagnostic_result_items', function (Blueprint $table): void {
            if (! Schema::hasColumn('diagnostic_result_items', 'order_item_id')) {
                $table->uuid('order_item_id')->nullable();
            }
        });

        Schema::table('encounters', function (Blueprint $table): void {
            if (! Schema::hasColumn('encounters', 'professional_id')) {
                $table->uuid('professional_id')->nullable();
            }
            if (! Schema::hasColumn('encounters', 'department_id')) {
                $table->uuid('department_id')->nullable();
            }
            if (! Schema::hasColumn('encounters', 'status')) {
                $table->string('status', 16)->default('in_progress');
            }
            if (! Schema::hasColumn('encounters', 'started_at')) {
                $table->timestampTz('started_at')->nullable();
            }
            if (! Schema::hasColumn('encounters', 'reason_text_encrypted')) {
                $table->text('reason_text_encrypted')->nullable();
            }
            if (! Schema::hasColumn('encounters', 'version')) {
                $table->integer('version')->default(1);
            }
        });

        Schema::table('health_measurements', function (Blueprint $table): void {
            if (! Schema::hasColumn('health_measurements', 'source_id')) {
                $table->uuid('source_id')->nullable();
            }
        });

        Schema::table('healthcare_facilities', function (Blueprint $table): void {
            if (! Schema::hasColumn('healthcare_facilities', 'latitude')) {
                $table->decimal('latitude', 9,6)->nullable();
            }
            if (! Schema::hasColumn('healthcare_facilities', 'longitude')) {
                $table->decimal('longitude', 9,6)->nullable();
            }
            if (! Schema::hasColumn('healthcare_facilities', 'dghs_facility_code')) {
                $table->string('dghs_facility_code', 32)->nullable();
            }
            if (! Schema::hasColumn('healthcare_facilities', 'license_number')) {
                $table->string('license_number', 64)->nullable();
            }
            if (! Schema::hasColumn('healthcare_facilities', 'license_expires_on')) {
                $table->date('license_expires_on')->nullable();
            }
        });

        Schema::table('healthcare_organizations', function (Blueprint $table): void {
            if (! Schema::hasColumn('healthcare_organizations', 'dghs_registration_number')) {
                $table->string('dghs_registration_number', 100)->nullable();
            }
            if (! Schema::hasColumn('healthcare_organizations', 'drug_license_number')) {
                $table->string('drug_license_number', 100)->nullable();
            }
            if (! Schema::hasColumn('healthcare_organizations', 'ambulance_available')) {
                $table->boolean('ambulance_available')->default(false);
            }
        });

        Schema::table('healthcare_packages', function (Blueprint $table): void {
            if (! Schema::hasColumn('healthcare_packages', 'summary')) {
                $table->string('summary', 300)->nullable();
            }
            if (! Schema::hasColumn('healthcare_packages', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('healthcare_packages', 'cover_media_id')) {
                $table->uuid('cover_media_id')->nullable();
            }
            if (! Schema::hasColumn('healthcare_packages', 'compare_at_minor')) {
                $table->bigInteger('compare_at_minor')->nullable();
            }
            if (! Schema::hasColumn('healthcare_packages', 'gender_rule')) {
                $table->string('gender_rule', 16)->default('any');
            }
            if (! Schema::hasColumn('healthcare_packages', 'age_min_years')) {
                $table->smallInteger('age_min_years')->nullable();
            }
            if (! Schema::hasColumn('healthcare_packages', 'age_max_years')) {
                $table->smallInteger('age_max_years')->nullable();
            }
            if (! Schema::hasColumn('healthcare_packages', 'validity_days')) {
                $table->smallInteger('validity_days')->nullable();
            }
            if (! Schema::hasColumn('healthcare_packages', 'home_collection')) {
                $table->boolean('home_collection')->default(false);
            }
        });

        Schema::table('home_care_plans', function (Blueprint $table): void {
            if (! Schema::hasColumn('home_care_plans', 'address_id')) {
                $table->uuid('address_id')->nullable();
            }
        });

        Schema::table('invoice_items', function (Blueprint $table): void {
            if (! Schema::hasColumn('invoice_items', 'charge_id')) {
                $table->uuid('charge_id')->nullable();
            }
            if (! Schema::hasColumn('invoice_items', 'position')) {
                $table->smallInteger('position')->nullable();
            }
            if (! Schema::hasColumn('invoice_items', 'unit_minor')) {
                $table->bigInteger('unit_minor')->nullable();
            }
            if (! Schema::hasColumn('invoice_items', 'discount_minor')) {
                $table->bigInteger('discount_minor')->nullable();
            }
            if (! Schema::hasColumn('invoice_items', 'tax_rate_id')) {
                $table->uuid('tax_rate_id')->nullable();
            }
            if (! Schema::hasColumn('invoice_items', 'line_minor')) {
                $table->bigInteger('line_minor')->nullable();
            }
        });

        Schema::table('invoices', function (Blueprint $table): void {
            if (! Schema::hasColumn('invoices', 'order_id')) {
                $table->uuid('order_id')->nullable();
            }
            if (! Schema::hasColumn('invoices', 'invoice_type')) {
                $table->string('invoice_type', 16)->nullable();
            }
            if (! Schema::hasColumn('invoices', 'corrects_invoice_id')) {
                $table->uuid('corrects_invoice_id')->nullable();
            }
            if (! Schema::hasColumn('invoices', 'subtotal_minor')) {
                $table->bigInteger('subtotal_minor')->nullable();
            }
            if (! Schema::hasColumn('invoices', 'discount_minor')) {
                $table->bigInteger('discount_minor')->nullable();
            }
            if (! Schema::hasColumn('invoices', 'tax_minor')) {
                $table->bigInteger('tax_minor')->nullable();
            }
            if (! Schema::hasColumn('invoices', 'voided_at')) {
                $table->timestampTz('voided_at')->nullable();
            }
        });

        Schema::table('legal_holds', function (Blueprint $table): void {
            if (! Schema::hasColumn('legal_holds', 'patient_id')) {
                $table->uuid('patient_id')->nullable();
            }
            if (! Schema::hasColumn('legal_holds', 'record_id')) {
                $table->uuid('record_id')->nullable();
            }
            if (! Schema::hasColumn('legal_holds', 'workspace_id')) {
                $table->uuid('workspace_id')->nullable();
            }
            if (! Schema::hasColumn('legal_holds', 'reason_code')) {
                $table->string('reason_code', 64)->nullable();
            }
            if (! Schema::hasColumn('legal_holds', 'reference')) {
                $table->string('reference', 120)->nullable();
            }
            if (! Schema::hasColumn('legal_holds', 'placed_by')) {
                $table->uuid('placed_by')->nullable();
            }
            if (! Schema::hasColumn('legal_holds', 'starts_at')) {
                $table->timestampTz('starts_at')->nullable();
            }
            if (! Schema::hasColumn('legal_holds', 'released_by')) {
                $table->uuid('released_by')->nullable();
            }
            if (! Schema::hasColumn('legal_holds', 'version')) {
                $table->integer('version')->default(1);
            }
        });

        Schema::table('medication_administrations', function (Blueprint $table): void {
            if (! Schema::hasColumn('medication_administrations', 'stay_id')) {
                $table->uuid('stay_id')->nullable();
            }
        });

        Schema::table('medication_reconciliations', function (Blueprint $table): void {
            if (! Schema::hasColumn('medication_reconciliations', 'version')) {
                $table->integer('version')->default(1);
            }
        });

        Schema::table('membership_invitations', function (Blueprint $table): void {
            if (! Schema::hasColumn('membership_invitations', 'role_id')) {
                $table->uuid('role_id')->nullable();
            }
        });

        Schema::table('memberships', function (Blueprint $table): void {
            if (! Schema::hasColumn('memberships', 'department_id')) {
                $table->uuid('department_id')->nullable();
            }
            if (! Schema::hasColumn('memberships', 'job_title')) {
                $table->string('job_title', 120)->nullable();
            }
        });

        Schema::table('message_attachments', function (Blueprint $table): void {
            if (! Schema::hasColumn('message_attachments', 'document_id')) {
                $table->uuid('document_id')->nullable();
            }
        });

        Schema::table('organizations', function (Blueprint $table): void {
            if (! Schema::hasColumn('organizations', 'legal_name')) {
                $table->string('legal_name', 200)->nullable();
            }
            if (! Schema::hasColumn('organizations', 'registration_number')) {
                $table->string('registration_number', 100)->nullable();
            }
            if (! Schema::hasColumn('organizations', 'trade_license_number')) {
                $table->string('trade_license_number', 100)->nullable();
            }
            if (! Schema::hasColumn('organizations', 'established_year')) {
                $table->smallInteger('established_year')->nullable();
            }
            if (! Schema::hasColumn('organizations', 'phone_e164')) {
                $table->string('phone_e164', 16)->nullable();
            }
            if (! Schema::hasColumn('organizations', 'email')) {
                $table->string('email', 254)->nullable();
            }
            if (! Schema::hasColumn('organizations', 'website_url')) {
                $table->string('website_url', 500)->nullable();
            }
            if (! Schema::hasColumn('organizations', 'area_id')) {
                $table->uuid('area_id')->nullable();
            }
            if (! Schema::hasColumn('organizations', 'address_line')) {
                $table->string('address_line', 300)->nullable();
            }
        });

        Schema::table('patients', function (Blueprint $table): void {
            if (! Schema::hasColumn('patients', 'name_en')) {
                $table->string('name_en', 150)->nullable();
            }
            if (! Schema::hasColumn('patients', 'name_bn')) {
                $table->string('name_bn', 150)->nullable();
            }
            if (! Schema::hasColumn('patients', 'birth_date_estimated')) {
                $table->boolean('birth_date_estimated')->default(false);
            }
            if (! Schema::hasColumn('patients', 'phone_e164')) {
                $table->string('phone_e164', 16)->nullable();
            }
            if (! Schema::hasColumn('patients', 'merged_into_patient_id')) {
                $table->uuid('merged_into_patient_id')->nullable();
            }
            if (! Schema::hasColumn('patients', 'marital_status')) {
                $table->string('marital_status', 16)->nullable();
            }
            if (! Schema::hasColumn('patients', 'occupation')) {
                $table->string('occupation', 100)->nullable();
            }
        });

        Schema::table('payment_provider_events', function (Blueprint $table): void {
            if (! Schema::hasColumn('payment_provider_events', 'gateway')) {
                $table->string('gateway', 32)->nullable();
            }
            if (! Schema::hasColumn('payment_provider_events', 'event_ref')) {
                $table->string('event_ref', 190)->nullable();
            }
            if (! Schema::hasColumn('payment_provider_events', 'signature_valid')) {
                $table->boolean('signature_valid')->default(false);
            }
            if (! Schema::hasColumn('payment_provider_events', 'payload_digest')) {
                $table->char('payload_digest', 64)->nullable();
            }
            if (! Schema::hasColumn('payment_provider_events', 'processed_outcome')) {
                $table->string('processed_outcome', 16)->nullable();
            }
        });

        Schema::table('payments', function (Blueprint $table): void {
            if (! Schema::hasColumn('payments', 'method')) {
                $table->string('method', 16)->nullable();
            }
            if (! Schema::hasColumn('payments', 'gateway')) {
                $table->string('gateway', 32)->nullable();
            }
            if (! Schema::hasColumn('payments', 'gateway_ref')) {
                $table->string('gateway_ref', 190)->nullable();
            }
            if (! Schema::hasColumn('payments', 'receipt_number')) {
                $table->string('receipt_number', 32)->nullable();
            }
            if (! Schema::hasColumn('payments', 'received_by')) {
                $table->uuid('received_by')->nullable();
            }
            if (! Schema::hasColumn('payments', 'paid_at')) {
                $table->timestampTz('paid_at')->nullable();
            }
        });

        Schema::table('prescriptions', function (Blueprint $table): void {
            if (! Schema::hasColumn('prescriptions', 'encounter_id')) {
                $table->uuid('encounter_id')->nullable();
            }
            if (! Schema::hasColumn('prescriptions', 'prescriber_id')) {
                $table->uuid('prescriber_id')->nullable();
            }
            if (! Schema::hasColumn('prescriptions', 'prescription_number')) {
                $table->string('prescription_number', 32)->nullable();
            }
            if (! Schema::hasColumn('prescriptions', 'status')) {
                $table->string('status', 16)->nullable();
            }
            if (! Schema::hasColumn('prescriptions', 'issued_at')) {
                $table->timestampTz('issued_at')->nullable();
            }
            if (! Schema::hasColumn('prescriptions', 'cancelled_at')) {
                $table->timestampTz('cancelled_at')->nullable();
            }
            if (! Schema::hasColumn('prescriptions', 'cancel_reason_code')) {
                $table->string('cancel_reason_code', 64)->nullable();
            }
            if (! Schema::hasColumn('prescriptions', 'replaces_id')) {
                $table->uuid('replaces_id')->nullable();
            }
            if (! Schema::hasColumn('prescriptions', 'version')) {
                $table->integer('version')->default(1);
            }
        });

        Schema::table('professional_credentials', function (Blueprint $table): void {
            if (! Schema::hasColumn('professional_credentials', 'issuing_country')) {
                $table->char('issuing_country', 2)->default('BD');
            }
            if (! Schema::hasColumn('professional_credentials', 'issued_on')) {
                $table->date('issued_on')->nullable();
            }
        });

        Schema::table('professionals', function (Blueprint $table): void {
            if (! Schema::hasColumn('professionals', 'registration_public')) {
                $table->boolean('registration_public')->default(false);
            }
        });

        Schema::table('provider_profiles', function (Blueprint $table): void {
            if (! Schema::hasColumn('provider_profiles', 'logo_document_id')) {
                $table->uuid('logo_document_id')->nullable();
            }
            if (! Schema::hasColumn('provider_profiles', 'cover_document_id')) {
                $table->uuid('cover_document_id')->nullable();
            }
            if (! Schema::hasColumn('provider_profiles', 'logo_media_id')) {
                $table->uuid('logo_media_id')->nullable();
            }
            if (! Schema::hasColumn('provider_profiles', 'cover_media_id')) {
                $table->uuid('cover_media_id')->nullable();
            }
        });

        Schema::table('reviews', function (Blueprint $table): void {
            if (! Schema::hasColumn('reviews', 'display_anonymous')) {
                $table->boolean('display_anonymous')->default(false);
            }
            if (! Schema::hasColumn('reviews', 'professional_id')) {
                $table->uuid('professional_id')->nullable();
            }
            if (! Schema::hasColumn('reviews', 'facility_id')) {
                $table->uuid('facility_id')->nullable();
            }
            if (! Schema::hasColumn('reviews', 'service_offering_id')) {
                $table->uuid('service_offering_id')->nullable();
            }
        });

        Schema::table('service_catalog', function (Blueprint $table): void {
            if (! Schema::hasColumn('service_catalog', 'icon_key')) {
                $table->string('icon_key', 40)->nullable();
            }
        });

        Schema::table('service_offerings', function (Blueprint $table): void {
            if (! Schema::hasColumn('service_offerings', 'facility_id')) {
                $table->uuid('facility_id')->nullable();
            }
            if (! Schema::hasColumn('service_offerings', 'professional_id')) {
                $table->uuid('professional_id')->nullable();
            }
            if (! Schema::hasColumn('service_offerings', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('service_offerings', 'duration_minutes')) {
                $table->smallInteger('duration_minutes')->nullable();
            }
            if (! Schema::hasColumn('service_offerings', 'delivery')) {
                $table->string('delivery', 16)->nullable();
            }
            if (! Schema::hasColumn('service_offerings', 'publication_status')) {
                $table->string('publication_status', 16)->nullable();
            }
        });

        Schema::table('tax_rates', function (Blueprint $table): void {
            if (! Schema::hasColumn('tax_rates', 'code')) {
                $table->string('code', 32)->nullable();
            }
            if (! Schema::hasColumn('tax_rates', 'rate_percent')) {
                $table->decimal('rate_percent', 18,6)->nullable();
            }
            if (! Schema::hasColumn('tax_rates', 'effective_from')) {
                $table->date('effective_from')->nullable();
            }
            if (! Schema::hasColumn('tax_rates', 'effective_until')) {
                $table->date('effective_until')->nullable();
            }
            if (! Schema::hasColumn('tax_rates', 'status')) {
                $table->string('status', 16)->nullable();
            }
        });

        Schema::table('test_catalog', function (Blueprint $table): void {
            if (! Schema::hasColumn('test_catalog', 'loinc_code')) {
                $table->string('loinc_code', 32)->nullable();
            }
            if (! Schema::hasColumn('test_catalog', 'is_imaging')) {
                $table->boolean('is_imaging')->default(false);
            }
            if (! Schema::hasColumn('test_catalog', 'preparation_text')) {
                $table->text('preparation_text')->nullable();
            }
        });

        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'phone_e164')) {
                $table->string('phone_e164', 16)->nullable();
            }
            if (! Schema::hasColumn('users', 'phone_verified_at')) {
                $table->timestampTz('phone_verified_at')->nullable();
            }
            if (! Schema::hasColumn('users', 'preferred_locale')) {
                $table->string('preferred_locale', 5)->default('en');
            }
            if (! Schema::hasColumn('users', 'version')) {
                $table->integer('version')->default(1);
            }
        });

        Schema::table('verification_requests', function (Blueprint $table): void {
            if (! Schema::hasColumn('verification_requests', 'patient_relationship_id')) {
                $table->uuid('patient_relationship_id')->nullable();
            }
            if (! Schema::hasColumn('verification_requests', 'subject_kind')) {
                $table->string('subject_kind', 32)->nullable();
            }
            if (! Schema::hasColumn('verification_requests', 'professional_id')) {
                $table->uuid('professional_id')->nullable();
            }
            if (! Schema::hasColumn('verification_requests', 'facility_id')) {
                $table->uuid('facility_id')->nullable();
            }
            if (! Schema::hasColumn('verification_requests', 'submitted_at')) {
                $table->timestampTz('submitted_at')->nullable();
            }
            if (! Schema::hasColumn('verification_requests', 'expires_on')) {
                $table->date('expires_on')->nullable();
            }
            if (! Schema::hasColumn('verification_requests', 'reviewer_note_encrypted')) {
                $table->text('reviewer_note_encrypted')->nullable();
            }
        });

        Schema::table('workspaces', function (Blueprint $table): void {
            if (! Schema::hasColumn('workspaces', 'workspace_type')) {
                $table->string('workspace_type', 16)->nullable();
            }
            if (! Schema::hasColumn('workspaces', 'version')) {
                $table->integer('version')->default(1);
            }
        });

        if (DB::getDriverName() !== 'pgsql') {
            if (! Schema::hasColumn('professionals', 'language_codes')) {
                Schema::table('professionals', fn (Blueprint $table) => $table->text('language_codes')->nullable());
            }

            return;
        }

        DB::statement('ALTER TABLE professionals ADD COLUMN IF NOT EXISTS language_codes varchar(8)[]');

        $this->foreignKey('access_order_items', 'service_offering_id', 'service_offerings');
        $this->foreignKey('access_order_items', 'test_offering_id', 'test_offerings');
        $this->foreignKey('access_order_items', 'package_id', 'healthcare_packages');
        $this->foreignKey('access_order_items', 'product_id', 'products');
        $this->foreignKey('access_orders', 'ordered_by', 'users');
        $this->foreignKey('access_orders', 'delivery_address_id', 'patient_addresses');
        $this->foreignKey('ai_governance_reviews', 'evidence_document_id', 'documents');
        $this->foreignKey('ai_outputs', 'output_document_id', 'documents');
        $this->foreignKey('ai_requests', 'workspace_id', 'workspaces');
        $this->foreignKey('ai_requests', 'conversation_id', 'ai_conversations');
        $this->foreignKey('ai_requests', 'consent_id', 'consent_grants');
        $this->foreignKey('ai_settings', 'workspace_id', 'workspaces');
        $this->foreignKey('ai_workflows', 'workspace_id', 'workspaces');
        $this->foreignKey('ai_workflows', 'approved_by', 'users');
        $this->foreignKey('allergies', 'recorded_by', 'users');
        $this->foreignKey('appointments', 'consultation_fee_id', 'consultation_fees');
        $this->foreignKey('bookings', 'availability_id', 'offering_availability');
        $this->foreignKey('bookings', 'order_item_id', 'access_order_items');
        $this->foreignKey('bookings', 'booked_by', 'users');
        $this->foreignKey('care_transitions', 'handover_document_id', 'documents');
        $this->foreignKey('care_visits', 'address_id', 'patient_addresses');
        $this->foreignKey('caregiver_assignments', 'relationship_id', 'patient_relationships');
        $this->foreignKey('clinical_notes', 'author_id', 'users');
        $this->foreignKey('clinical_notes', 'amends_id', 'clinical_notes');
        $this->foreignKey('conditions', 'recorded_by', 'users');
        $this->foreignKey('consent_grants', 'consent_version_id', 'consent_versions');
        $this->foreignKey('consent_grants', 'relationship_id', 'patient_relationships');
        $this->foreignKey('consent_grants', 'recorded_by', 'users');
        $this->foreignKey('corrective_actions', 'assessment_id', 'compliance_assessments');
        $this->foreignKey('departments', 'facility_id', 'healthcare_facilities');
        $this->foreignKey('departments', 'specialty_id', 'specialties');
        $this->foreignKey('diagnostic_orders', 'record_id', 'patient_records');
        $this->foreignKey('diagnostic_orders', 'encounter_id', 'encounters');
        $this->foreignKey('diagnostic_orders', 'requested_by', 'professionals');
        $this->foreignKey('diagnostic_reports', 'order_id', 'diagnostic_orders');
        $this->foreignKey('diagnostic_reports', 'performed_by', 'users');
        $this->foreignKey('diagnostic_reports', 'verified_by', 'users');
        $this->foreignKey('diagnostic_reports', 'document_id', 'documents');
        $this->foreignKey('diagnostic_result_items', 'order_item_id', 'diagnostic_order_items');
        $this->foreignKey('encounters', 'professional_id', 'professionals');
        $this->foreignKey('encounters', 'department_id', 'departments');
        $this->foreignKey('health_measurements', 'source_id', 'health_data_sources');
        $this->foreignKey('healthcare_packages', 'cover_media_id', 'media_assets');
        $this->foreignKey('home_care_plans', 'address_id', 'patient_addresses');
        $this->foreignKey('invoice_items', 'charge_id', 'charges');
        $this->foreignKey('invoice_items', 'tax_rate_id', 'tax_rates');
        $this->foreignKey('invoices', 'order_id', 'access_orders');
        $this->foreignKey('invoices', 'corrects_invoice_id', 'invoices');
        $this->foreignKey('legal_holds', 'patient_id', 'patients');
        $this->foreignKey('legal_holds', 'record_id', 'patient_records');
        $this->foreignKey('legal_holds', 'workspace_id', 'workspaces');
        $this->foreignKey('legal_holds', 'placed_by', 'users');
        $this->foreignKey('legal_holds', 'released_by', 'users');
        $this->foreignKey('medication_administrations', 'stay_id', 'inpatient_stays');
        $this->foreignKey('membership_invitations', 'role_id', 'roles');
        $this->foreignKey('memberships', 'department_id', 'departments');
        $this->foreignKey('message_attachments', 'document_id', 'documents');
        $this->foreignKey('organizations', 'area_id', 'administrative_areas');
        $this->foreignKey('patients', 'merged_into_patient_id', 'patients');
        $this->foreignKey('payments', 'received_by', 'users');
        $this->foreignKey('prescriptions', 'encounter_id', 'encounters');
        $this->foreignKey('prescriptions', 'prescriber_id', 'professionals');
        $this->foreignKey('prescriptions', 'replaces_id', 'prescriptions');
        $this->foreignKey('provider_profiles', 'logo_document_id', 'documents');
        $this->foreignKey('provider_profiles', 'cover_document_id', 'documents');
        $this->foreignKey('provider_profiles', 'logo_media_id', 'media_assets');
        $this->foreignKey('provider_profiles', 'cover_media_id', 'media_assets');
        $this->foreignKey('reviews', 'professional_id', 'professionals');
        $this->foreignKey('reviews', 'facility_id', 'healthcare_facilities');
        $this->foreignKey('reviews', 'service_offering_id', 'service_offerings');
        $this->foreignKey('service_offerings', 'facility_id', 'healthcare_facilities');
        $this->foreignKey('service_offerings', 'professional_id', 'professionals');
        $this->foreignKey('verification_requests', 'patient_relationship_id', 'patient_relationships');
        $this->foreignKey('verification_requests', 'professional_id', 'professionals');
        $this->foreignKey('verification_requests', 'facility_id', 'healthcare_facilities');

        $this->check('access_orders', 'fulfilment_mode', "'on_site', 'pickup', 'home_delivery', 'home_collection'");
        $this->check('ai_outputs', 'safety_outcome', "'passed', 'limited', 'blocked'");
        $this->check('ai_workflows', 'status', "'draft', 'approved', 'retired'");
        $this->check('allergies', 'category', "'medication', 'food', 'environment', 'other'");
        $this->check('allergies', 'severity', "'mild', 'moderate', 'severe'");
        $this->check('allergies', 'verification_status', "'unconfirmed', 'confirmed', 'refuted'");
        $this->check('beds', 'bed_type', "'general', 'cabin', 'icu', 'hdu', 'ccu', 'nicu', 'picu', 'isolation'");
        $this->check('billing_accounts', 'status', "'active', 'closed'");
        $this->check('clinical_notes', 'note_type', "'progress', 'history', 'examination', 'assessment', 'plan', 'advice', 'discharge', 'nursing'");
        $this->check('clinical_notes', 'status', "'draft', 'signed', 'amended', 'entered_in_error'");
        $this->check('conditions', 'category', "'problem_list', 'encounter_diagnosis', 'health_concern'");
        $this->check('conditions', 'severity', "'mild', 'moderate', 'severe'");
        $this->check('conditions', 'verification_status', "'provisional', 'confirmed', 'refuted'");
        $this->check('consent_grants', 'capture_method', "'account', 'point_of_care', 'staff_recorded'");
        $this->check('devices', 'platform', "'web', 'android', 'ios'");
        $this->check('encounters', 'status', "'planned', 'in_progress', 'finished', 'cancelled'");
        $this->check('healthcare_packages', 'gender_rule', "'any', 'female', 'male'");
        $this->check('invoices', 'invoice_type', "'invoice', 'credit_note'");
        $this->check('patients', 'marital_status', "'single', 'married', 'widowed', 'divorced', 'unknown'");
        $this->check('payment_provider_events', 'processed_outcome', "'applied', 'duplicate', 'ignored', 'rejected'");
        $this->check('payments', 'method', "'card', 'mobile_money', 'bank', 'cash', 'insurance'");
        $this->check('prescriptions', 'status', "'draft', 'issued', 'cancelled', 'completed'");
        $this->check('service_offerings', 'delivery', "'in_person', 'video', 'home'");
        $this->check('service_offerings', 'publication_status', "'draft', 'published', 'suspended'");
        $this->check('tax_rates', 'status', "'active', 'retired'");
        $this->check('users', 'preferred_locale', "'en', 'bn'");
        $this->check('verification_requests', 'subject_kind', "'identity', 'professional', 'organization', 'facility', 'patient_relationship'");
        $this->check('workspaces', 'workspace_type', "'solo_practice', 'clinic', 'hospital', 'laboratory', 'pharmacy', 'ambulance'");

        DB::statement('ALTER TABLE access_orders ALTER COLUMN ordered_at DROP NOT NULL');
        DB::statement('ALTER TABLE invoices ALTER COLUMN issued_at DROP NOT NULL');
        DB::statement('ALTER TABLE payment_provider_events ALTER COLUMN payment_id DROP NOT NULL');
        DB::statement('ALTER TABLE ai_requests ALTER COLUMN patient_id DROP NOT NULL');
        DB::statement('ALTER TABLE ai_requests ALTER COLUMN model_key DROP NOT NULL');
        DB::statement('ALTER TABLE ai_requests ALTER COLUMN finished_at DROP NOT NULL');
        DB::statement('ALTER TABLE ai_outputs ALTER COLUMN output_text_encrypted DROP NOT NULL');
        DB::statement('ALTER TABLE ai_workflows ALTER COLUMN workflow_key TYPE varchar(100)');

        // A view that reads a column blocks its type change, so views are set
        // aside and recreated unchanged.
        $views = DB::select('SELECT viewname, definition FROM pg_views WHERE schemaname = current_schema() ORDER BY viewname');
        foreach ($views as $view) {
            DB::statement("DROP VIEW {$view->viewname}");
        }

        $this->timestampTz('users', 'email_verified_at');
        $this->timestampTz('users', 'email_change_expires_at');
        $this->timestampTz('memberships', 'joined_at');
        $this->timestampTz('verification_requests', 'decision_at');
        $this->timestampTz('audit_events', 'occurred_at');
        $this->timestampTz('access_reviews', 'reviewed_at');
        $this->timestampTz('break_glass_accesses', 'expires_at');
        $this->timestampTz('break_glass_accesses', 'ended_at');
        $this->timestampTz('temporary_access_grants', 'expires_at');
        $this->timestampTz('temporary_access_grants', 'ended_at');
        $this->timestampTz('devices', 'last_seen_at');
        $this->timestampTz('devices', 'revoked_at');
        $this->timestampTz('idempotency_keys', 'expires_at');
        $this->timestampTz('membership_invitations', 'expires_at');
        $this->timestampTz('membership_invitations', 'revoked_at');
        $this->timestampTz('membership_invitations', 'accepted_at');
        $this->timestampTz('patient_connections', 'responded_at');
        $this->timestampTz('patient_connections', 'ended_at');
        $this->timestampTz('professional_scopes', 'valid_until');
        $this->timestampTz('health_passports', 'generated_at');
        $this->timestampTz('health_measurements', 'measured_at');
        $this->timestampTz('family_members', 'revoked_at');
        $this->timestampTz('patient_delegates', 'valid_from');
        $this->timestampTz('patient_delegates', 'valid_until');
        $this->timestampTz('patient_delegates', 'revoked_at');
        $this->timestampTz('patient_records', 'event_at');
        $this->timestampTz('patient_records', 'recorded_at');
        $this->timestampTz('encounters', 'ended_at');
        $this->timestampTz('procedures', 'performed_at');
        $this->timestampTz('immunizations', 'administered_at');
        $this->timestampTz('referrals', 'answered_at');
        $this->timestampTz('patient_record_amendments', 'previous_event_at');
        $this->timestampTz('patient_record_amendments', 'amended_at');
        $this->timestampTz('schedules', 'starts_at');
        $this->timestampTz('care_coordination_cases', 'closed_at');
        $this->timestampTz('care_enrollments', 'enrolled_at');
        $this->timestampTz('care_enrollments', 'ended_at');
        $this->timestampTz('care_episodes', 'starts_at');
        $this->timestampTz('care_episodes', 'ends_at');
        $this->timestampTz('care_visits', 'scheduled_at');
        $this->timestampTz('care_visits', 'arrived_at');
        $this->timestampTz('care_visits', 'finished_at');
        $this->timestampTz('care_tasks', 'due_at');
        $this->timestampTz('care_tasks', 'completed_at');
        $this->timestampTz('rehabilitation_sessions', 'scheduled_at');
        $this->timestampTz('medication_support_tasks', 'due_at');
        $this->timestampTz('medication_support_tasks', 'confirmed_at');
        $this->timestampTz('patient_engagement_events', 'occurred_at');
        $this->timestampTz('follow_ups', 'reminded_at');
        $this->timestampTz('care_escalations', 'raised_at');
        $this->timestampTz('care_escalations', 'acknowledged_at');
        $this->timestampTz('care_escalations', 'resolved_at');
        $this->timestampTz('care_transitions', 'answered_at');
        $this->timestampTz('diagnostic_reports', 'issued_at');
        $this->timestampTz('laboratory_work_items', 'started_at');
        $this->timestampTz('laboratory_work_items', 'finished_at');
        $this->timestampTz('imaging_studies', 'performed_at');
        $this->timestampTz('specimens', 'collected_at');
        $this->timestampTz('specimens', 'received_at');
        $this->timestampTz('diagnostic_processing_events', 'occurred_at');
        $this->timestampTz('diagnostic_quality_reviews', 'reviewed_at');
        $this->timestampTz('medication_dispenses', 'dispensed_at');
        $this->timestampTz('medication_administrations', 'scheduled_at');
        $this->timestampTz('medication_administrations', 'administered_at');
        $this->timestampTz('medication_reconciliations', 'reconciled_at');
        $this->timestampTz('medication_safety_reviews', 'reviewed_at');
        $this->timestampTz('refill_requests', 'requested_at');
        $this->timestampTz('refill_requests', 'answered_at');
        $this->timestampTz('access_orders', 'ordered_at');
        $this->timestampTz('invoices', 'issued_at');
        $this->timestampTz('invoices', 'due_at');
        $this->timestampTz('payment_provider_events', 'occurred_at');
        $this->timestampTz('stock_movements', 'occurred_at');
        $this->timestampTz('system_connections', 'activated_at');
        $this->timestampTz('system_connections', 'revoked_at');
        $this->timestampTz('exchange_transactions', 'received_at');
        $this->timestampTz('exchange_transactions', 'completed_at');
        $this->timestampTz('source_records', 'imported_at');
        $this->timestampTz('sync_runs', 'started_at');
        $this->timestampTz('sync_runs', 'finished_at');
        $this->timestampTz('consent_grants', 'valid_from');
        $this->timestampTz('consent_grants', 'valid_until');
        $this->timestampTz('consent_grants', 'revoked_at');
        $this->timestampTz('consent_events', 'occurred_at');
        $this->timestampTz('share_links', 'expires_at');
        $this->timestampTz('share_links', 'revoked_at');
        $this->timestampTz('data_subject_requests', 'due_at');
        $this->timestampTz('data_subject_requests', 'resolved_at');
        $this->timestampTz('legal_holds', 'released_at');
        $this->timestampTz('clinical_safety_cases', 'approved_at');
        $this->timestampTz('notifications', 'read_at');
        $this->timestampTz('message_threads', 'last_message_at');
        $this->timestampTz('message_participants', 'last_read_at');
        $this->timestampTz('messages', 'sent_at');
        $this->timestampTz('support_tickets', 'escalated_at');
        $this->timestampTz('support_tickets', 'resolved_at');
        $this->timestampTz('support_messages', 'sent_at');

        foreach ($views as $view) {
            DB::statement("CREATE VIEW {$view->viewname} AS {$view->definition}");
        }
    }

    public function down(): void
    {
        foreach (self::ADDED as $table => $columns) {
            $present = array_values(array_filter($columns, fn (string $column): bool => Schema::hasColumn($table, $column)));
            foreach ($present as $column) {
                // SQLite refuses to drop a column that a foreign key or an index still names.
                if (DB::getDriverName() === 'sqlite' && $this->sqliteColumnBound($table, $column)) {
                    continue;
                }
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropColumn($column));
            }
        }

        if (Schema::hasColumn('professionals', 'language_codes')) {
            Schema::table('professionals', fn (Blueprint $table) => $table->dropColumn('language_codes'));
        }
        // timestamptz, the relaxed NOT NULLs and the wider workflow_key stay:
        // they hold every value the old types did.
    }

    private function sqliteColumnBound(string $table, string $column): bool
    {
        foreach (DB::select("PRAGMA foreign_key_list({$table})") as $key) {
            if ($key->from === $column || $key->to === $column) {
                return true;
            }
        }
        foreach (DB::select("PRAGMA index_list({$table})") as $index) {
            $name = str_replace('"', '""', (string) $index->name);
            foreach (DB::select('PRAGMA index_info("' . $name . '")') as $info) {
                if ($info->name === $column) {
                    return true;
                }
            }
        }

        return false;
    }

    private function foreignKey(string $table, string $column, string $references): void
    {
        $name = "{$table}_{$column}_foreign";
        if ($this->constraintExists($name)) {
            return;
        }
        DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} FOREIGN KEY ({$column}) REFERENCES {$references} (id) ON DELETE RESTRICT");
    }

    private function check(string $table, string $column, string $allowed): void
    {
        $name = "{$table}_{$column}_check";
        if ($this->constraintExists($name)) {
            return;
        }
        DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$column} IS NULL OR {$column} IN ({$allowed}))");
    }

    private function timestampTz(string $table, string $column): void
    {
        $type = DB::scalar('SELECT data_type FROM information_schema.columns WHERE table_schema = current_schema() AND table_name = ? AND column_name = ?', [$table, $column]);
        if ($type === 'timestamp without time zone') {
            DB::statement("ALTER TABLE {$table} ALTER COLUMN {$column} TYPE timestamptz USING {$column} AT TIME ZONE 'UTC'");
        }
    }

    private function constraintExists(string $name): bool
    {
        return DB::table('pg_constraint')->where('conname', $name)->exists();
    }
};
