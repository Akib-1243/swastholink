<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Wave 3 of the tables designed in docs/database/data-dictionary.json.
 *
 * 20 tables: claim_items, reimbursements, procurement_cases, requisitions, suppliers, purchase_orders, payables, compensation_entries, commissions, settlements, ledger_accounts, journal_entries, journal_lines, financial_reconciliations, financial_report_runs, settlement_items, requisition_items, purchase_order_items, receipts, receipt_items.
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
        Schema::create('claim_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('claim_id')->constrained('claims')->restrictOnDelete();
            $table->foreignUuid('invoice_item_id')->constrained('invoice_items')->restrictOnDelete();
            $table->bigInteger('claimed_minor');
            $table->bigInteger('approved_minor')->nullable();
            $table->string('rejection_code', 64)->nullable();
            $table->timestampsTz();
            $table->unique(['claim_id', 'invoice_item_id']);
            $table->index(['invoice_item_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE claim_items ADD CONSTRAINT claim_items_check_1 CHECK (approved_minor <= claimed_minor)");
        }

        Schema::create('reimbursements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('claim_id')->constrained('claims')->restrictOnDelete();
            $table->foreignUuid('payment_id')->nullable()->constrained('payments')->restrictOnDelete();
            $table->char('currency', 3);
            $table->bigInteger('amount_minor');
            $table->string('status', 16);
            $table->timestampTz('received_at')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['claim_id']);
            $table->index(['payment_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS claims_id_currency_key ON claims (id, currency)");
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE reimbursements ADD CONSTRAINT reimbursements_status_enum CHECK (status IN ('expected', 'received', 'cancelled'))");
            DB::statement("ALTER TABLE reimbursements ADD CONSTRAINT reimbursements_check_1 CHECK (amount_minor > 0)");
            DB::statement("ALTER TABLE reimbursements ADD CONSTRAINT reimbursements_check_2 CHECK ((status = 'received') = (received_at is not null))");
            DB::statement("ALTER TABLE reimbursements ADD CONSTRAINT reimbursements_claim_id_currency_fkey FOREIGN KEY (claim_id, currency) REFERENCES claims (id, currency) ON DELETE RESTRICT");
        }

        Schema::create('procurement_cases', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->string('case_number', 32);
            $table->string('title', 200);
            $table->foreignUuid('requested_by')->constrained('users')->restrictOnDelete();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['workspace_id', 'case_number']);
            $table->index(['requested_by']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE procurement_cases ADD CONSTRAINT procurement_cases_status_enum CHECK (status IN ('open', 'ordered', 'completed', 'cancelled'))");
        }

        Schema::create('requisitions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('case_id')->nullable()->constrained('procurement_cases')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('warehouse_id')->constrained('warehouses')->restrictOnDelete();
            $table->string('requisition_number', 32);
            $table->foreignUuid('requested_by')->constrained('users')->restrictOnDelete();
            $table->date('needed_on')->nullable();
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('approved_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['workspace_id', 'requisition_number']);
            $table->index(['approved_by']);
            $table->index(['case_id']);
            $table->index(['requested_by']);
            $table->index(['warehouse_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE requisitions ADD CONSTRAINT requisitions_status_enum CHECK (status IN ('draft', 'submitted', 'approved', 'declined', 'ordered', 'cancelled'))");
            DB::statement("ALTER TABLE requisitions ADD CONSTRAINT requisitions_check_1 CHECK (approved_by <> requested_by and (status not in ('approved','ordered') or approved_by is not null))");
        }

        Schema::create('suppliers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('organization_id')->nullable()->constrained('organizations')->restrictOnDelete();
            $table->string('name', 200);
            $table->string('supplier_code', 64);
            $table->string('phone_e164', 16)->nullable();
            $table->string('email', 254)->nullable();
            $table->string('license_number', 64)->nullable();
            $table->date('license_expires_on')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['workspace_id', 'supplier_code']);
            $table->index(['organization_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE suppliers ADD CONSTRAINT suppliers_status_enum CHECK (status IN ('pending', 'approved', 'suspended'))");
        }

        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('case_id')->nullable()->constrained('procurement_cases')->restrictOnDelete();
            $table->foreignUuid('requisition_id')->nullable()->constrained('requisitions')->restrictOnDelete();
            $table->foreignUuid('supplier_id')->constrained('suppliers')->restrictOnDelete();
            $table->string('order_number', 32);
            $table->char('currency', 3);
            $table->bigInteger('total_minor');
            $table->foreignUuid('ordered_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('ordered_at')->nullable();
            $table->date('expected_on')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['workspace_id', 'order_number']);
            $table->index(['approved_by']);
            $table->index(['case_id']);
            $table->index(['ordered_by']);
            $table->index(['requisition_id']);
            $table->index(['supplier_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE purchase_orders ADD CONSTRAINT purchase_orders_status_enum CHECK (status IN ('draft', 'approved', 'sent', 'part_received', 'received', 'cancelled'))");
            DB::statement("ALTER TABLE purchase_orders ADD CONSTRAINT purchase_orders_check_1 CHECK (approved_by <> ordered_by and (status in ('draft','cancelled') or approved_by is not null))");
        }

        Schema::create('payables', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('counterparty_id')->constrained('organizations')->restrictOnDelete();
            $table->foreignUuid('purchase_order_id')->nullable()->constrained('purchase_orders')->restrictOnDelete();
            $table->string('bill_reference', 64);
            $table->bigInteger('amount_minor');
            $table->bigInteger('paid_minor')->default(0);
            $table->char('currency', 3);
            $table->timestampTz('due_at')->nullable();
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['workspace_id', 'counterparty_id', 'bill_reference']);
            $table->index(['approved_by']);
            $table->index(['counterparty_id']);
            $table->index(['purchase_order_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE payables ADD CONSTRAINT payables_status_enum CHECK (status IN ('open', 'approved', 'part_paid', 'paid', 'cancelled'))");
            DB::statement("ALTER TABLE payables ADD CONSTRAINT payables_check_1 CHECK (paid_minor <= amount_minor and (status <> 'paid' or paid_minor = amount_minor))");
        }

        Schema::create('compensation_entries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('membership_id')->constrained('memberships')->restrictOnDelete();
            $table->date('period_start');
            $table->date('period_end');
            $table->string('component', 24);
            $table->bigInteger('amount_minor');
            $table->char('currency', 3);
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['approved_by']);
            $table->index(['membership_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE compensation_entries ADD CONSTRAINT compensation_entries_component_enum CHECK (component IN ('salary', 'allowance', 'consultation_share', 'bonus', 'deduction'))");
            DB::statement("ALTER TABLE compensation_entries ADD CONSTRAINT compensation_entries_status_enum CHECK (status IN ('draft', 'approved', 'paid', 'cancelled'))");
            DB::statement("ALTER TABLE compensation_entries ADD CONSTRAINT compensation_entries_check_1 CHECK (period_end >= period_start)");
            DB::statement("ALTER TABLE compensation_entries ADD CONSTRAINT compensation_entries_check_2 CHECK (status not in ('approved','paid') or approved_by is not null)");
        }

        Schema::create('commissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('payment_id')->constrained('payments')->restrictOnDelete();
            $table->foreignUuid('beneficiary_id')->constrained('organizations')->restrictOnDelete();
            $table->decimal('rate_percent', 18, 6);
            $table->bigInteger('amount_minor');
            $table->char('currency', 3);
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['payment_id', 'beneficiary_id']);
            $table->index(['beneficiary_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS payments_id_currency_key ON payments (id, currency)");
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS payments_id_currency_key ON payments (id, currency)");
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE commissions ADD CONSTRAINT commissions_status_enum CHECK (status IN ('accrued', 'settled', 'reversed'))");
            DB::statement("ALTER TABLE commissions ADD CONSTRAINT commissions_check_1 CHECK (rate_percent between 0 and 100)");
            DB::statement("ALTER TABLE commissions ADD CONSTRAINT commissions_payment_id_currency_fkey FOREIGN KEY (payment_id, currency) REFERENCES payments (id, currency) ON DELETE RESTRICT");
        }

        Schema::create('settlements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->string('gateway', 32);
            $table->string('gateway_ref', 190);
            $table->bigInteger('gross_minor');
            $table->bigInteger('fee_minor');
            $table->bigInteger('net_minor');
            $table->char('currency', 3);
            $table->date('period_start');
            $table->date('period_end');
            $table->timestampTz('settled_at')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['gateway', 'gateway_ref']);
            $table->unique(['id', 'currency']);
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE settlements ADD CONSTRAINT settlements_status_enum CHECK (status IN ('expected', 'received', 'reconciled'))");
            DB::statement("ALTER TABLE settlements ADD CONSTRAINT settlements_check_1 CHECK (net_minor = gross_minor - fee_minor and period_end >= period_start)");
        }

        Schema::create('ledger_accounts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->string('code', 32);
            $table->string('name', 150);
            $table->string('account_type', 16);
            $table->char('currency', 3);
            $table->uuid('parent_id')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['id', 'workspace_id', 'currency']);
            $table->unique(['workspace_id', 'code']);
            $table->index(['parent_id']);
        });

        Schema::table('ledger_accounts', function (Blueprint $table) {
            $table->foreign('parent_id')->references('id')->on('ledger_accounts')->nullOnDelete();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE ledger_accounts ADD CONSTRAINT ledger_accounts_account_type_enum CHECK (account_type IN ('asset', 'liability', 'equity', 'income', 'expense'))");
            DB::statement("ALTER TABLE ledger_accounts ADD CONSTRAINT ledger_accounts_status_enum CHECK (status IN ('active', 'closed'))");
        }

        Schema::create('journal_entries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->string('entry_number', 32);
            $table->char('currency', 3);
            $table->string('description', 255);
            $table->string('source_type', 64)->nullable();
            $table->uuid('source_id')->nullable();
            $table->date('entry_date');
            $table->timestampTz('posted_at')->nullable();
            $table->foreignUuid('posted_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->uuid('reverses_id')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['id', 'workspace_id', 'currency']);
            $table->unique(['workspace_id', 'entry_number']);
            $table->index(['posted_by']);
        });

        Schema::table('journal_entries', function (Blueprint $table) {
            $table->foreign('reverses_id')->references('id')->on('journal_entries')->nullOnDelete();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE journal_entries ADD CONSTRAINT journal_entries_status_enum CHECK (status IN ('draft', 'posted'))");
            DB::statement("ALTER TABLE journal_entries ADD CONSTRAINT journal_entries_check_1 CHECK ((status = 'posted') = (posted_at is not null) and (posted_at is null) = (posted_by is null))");
            DB::statement("CREATE UNIQUE INDEX journal_entries_reverses_id_uniq ON journal_entries (reverses_id) WHERE reverses_id IS NOT NULL");
            DB::statement("CREATE UNIQUE INDEX journal_entries_source_type_source_id_uniq ON journal_entries (source_type, source_id) WHERE (source_id IS NOT NULL) AND (reverses_id IS NULL)");
        }

        Schema::create('journal_lines', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('journal_id')->constrained('journal_entries')->restrictOnDelete();
            $table->foreignUuid('account_id')->constrained('ledger_accounts')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->char('currency', 3);
            $table->bigInteger('debit_minor');
            $table->bigInteger('credit_minor');
            $table->string('memo', 255)->nullable();
            $table->timestampsTz();
            $table->index(['account_id']);
            $table->index(['journal_id']);
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS ledger_accounts_id_workspace_id_currency_key ON ledger_accounts (id, workspace_id, currency)");
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS journal_entries_id_workspace_id_currency_key ON journal_entries (id, workspace_id, currency)");
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE journal_lines ADD CONSTRAINT journal_lines_check_1 CHECK ((debit_minor = 0) <> (credit_minor = 0))");
            DB::statement("ALTER TABLE journal_lines ADD CONSTRAINT journal_lines_account_id_workspace_id_currency_fkey FOREIGN KEY (account_id, workspace_id, currency) REFERENCES ledger_accounts (id, workspace_id, currency) ON DELETE RESTRICT");
            DB::statement("ALTER TABLE journal_lines ADD CONSTRAINT journal_lines_journal_id_workspace_id_currency_fkey FOREIGN KEY (journal_id, workspace_id, currency) REFERENCES journal_entries (id, workspace_id, currency) ON DELETE RESTRICT");
        }

        Schema::create('financial_reconciliations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('settlement_id')->nullable()->constrained('settlements')->restrictOnDelete();
            $table->date('period_start');
            $table->date('period_end');
            $table->bigInteger('expected_minor');
            $table->bigInteger('actual_minor');
            $table->char('currency', 3);
            $table->foreignUuid('prepared_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('reviewed_at')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['prepared_by']);
            $table->index(['reviewed_by']);
            $table->index(['settlement_id']);
            $table->index(['workspace_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE financial_reconciliations ADD CONSTRAINT financial_reconciliations_status_enum CHECK (status IN ('open', 'matched', 'different', 'closed'))");
            DB::statement("ALTER TABLE financial_reconciliations ADD CONSTRAINT financial_reconciliations_check_1 CHECK (period_end >= period_start and reviewed_by <> prepared_by)");
        }

        Schema::create('financial_report_runs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('requested_by')->constrained('users')->restrictOnDelete();
            $table->string('report_type', 64);
            $table->date('period_start');
            $table->date('period_end');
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
            DB::statement("ALTER TABLE financial_report_runs ADD CONSTRAINT financial_report_runs_status_enum CHECK (status IN ('queued', 'running', 'completed', 'failed'))");
            DB::statement("ALTER TABLE financial_report_runs ADD CONSTRAINT financial_report_runs_check_1 CHECK (period_end >= period_start)");
        }

        Schema::create('settlement_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('settlement_id')->constrained('settlements')->restrictOnDelete();
            $table->foreignUuid('payment_id')->nullable()->constrained('payments')->restrictOnDelete();
            $table->foreignUuid('refund_id')->nullable()->constrained('refunds')->restrictOnDelete();
            $table->char('currency', 3);
            $table->bigInteger('signed_minor');
            $table->timestampsTz();
            $table->index(['settlement_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("CREATE UNIQUE INDEX IF NOT EXISTS settlements_id_currency_key ON settlements (id, currency)");
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE settlement_items ADD CONSTRAINT settlement_items_check_1 CHECK (num_nonnulls(payment_id,refund_id) = 1 and (payment_id is null) = (signed_minor < 0) and signed_minor <> 0)");
            DB::statement("CREATE UNIQUE INDEX settlement_items_payment_id_uniq ON settlement_items (payment_id) WHERE payment_id IS NOT NULL");
            DB::statement("CREATE UNIQUE INDEX settlement_items_refund_id_uniq ON settlement_items (refund_id) WHERE refund_id IS NOT NULL");
            DB::statement("ALTER TABLE settlement_items ADD CONSTRAINT settlement_items_settlement_id_currency_fkey FOREIGN KEY (settlement_id, currency) REFERENCES settlements (id, currency) ON DELETE RESTRICT");
        }

        Schema::create('requisition_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('requisition_id')->constrained('requisitions')->restrictOnDelete();
            $table->foreignUuid('product_id')->constrained('products')->restrictOnDelete();
            $table->decimal('quantity', 18, 6);
            $table->string('note', 255)->nullable();
            $table->timestampsTz();
            $table->unique(['requisition_id', 'product_id']);
            $table->index(['product_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE requisition_items ADD CONSTRAINT requisition_items_check_1 CHECK (quantity > 0)");
        }

        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('purchase_order_id')->constrained('purchase_orders')->restrictOnDelete();
            $table->foreignUuid('product_id')->constrained('products')->restrictOnDelete();
            $table->decimal('quantity', 18, 6);
            $table->bigInteger('unit_minor');
            $table->decimal('received_quantity', 18, 6)->default('0');
            $table->timestampsTz();
            $table->unique(['purchase_order_id', 'product_id']);
            $table->index(['product_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE purchase_order_items ADD CONSTRAINT purchase_order_items_check_1 CHECK (quantity > 0 and received_quantity >= 0)");
        }

        Schema::create('receipts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('purchase_order_id')->constrained('purchase_orders')->restrictOnDelete();
            $table->foreignUuid('warehouse_id')->constrained('warehouses')->restrictOnDelete();
            $table->string('receipt_number', 32);
            $table->string('supplier_invoice_ref', 64)->nullable();
            $table->foreignUuid('received_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('received_at');
            $table->string('status', 16);
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['warehouse_id', 'receipt_number']);
            $table->index(['purchase_order_id']);
            $table->index(['received_by']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE receipts ADD CONSTRAINT receipts_status_enum CHECK (status IN ('draft', 'accepted', 'rejected'))");
        }

        Schema::create('receipt_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('receipt_id')->constrained('receipts')->restrictOnDelete();
            $table->foreignUuid('purchase_order_item_id')->constrained('purchase_order_items')->restrictOnDelete();
            $table->foreignUuid('batch_id')->constrained('product_batches')->restrictOnDelete();
            $table->decimal('quantity', 18, 6);
            $table->decimal('rejected_quantity', 18, 6)->default('0');
            $table->foreignUuid('movement_id')->nullable()->constrained('stock_movements')->restrictOnDelete();
            $table->timestampsTz();
            $table->unique(['receipt_id', 'purchase_order_item_id', 'batch_id']);
            $table->index(['batch_id']);
            $table->index(['movement_id']);
            $table->index(['purchase_order_item_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE receipt_items ADD CONSTRAINT receipt_items_check_1 CHECK (quantity >= 0 and rejected_quantity >= 0 and quantity + rejected_quantity > 0)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('receipt_items');
        Schema::dropIfExists('receipts');
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('requisition_items');
        Schema::dropIfExists('settlement_items');
        Schema::dropIfExists('financial_report_runs');
        Schema::dropIfExists('financial_reconciliations');
        Schema::dropIfExists('journal_lines');
        Schema::dropIfExists('journal_entries');
        Schema::dropIfExists('ledger_accounts');
        Schema::dropIfExists('settlements');
        Schema::dropIfExists('commissions');
        Schema::dropIfExists('compensation_entries');
        Schema::dropIfExists('payables');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('requisitions');
        Schema::dropIfExists('procurement_cases');
        Schema::dropIfExists('reimbursements');
        Schema::dropIfExists('claim_items');
    }
};
