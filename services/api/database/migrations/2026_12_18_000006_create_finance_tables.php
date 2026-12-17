<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('billing_accounts', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('workspace_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('currency', 3)->default('BDT');
            $table->unsignedBigInteger('balance_minor')->default(0);
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['patient_id', 'workspace_id']);
            $table->index(['patient_id']);
        });

        Schema::create('invoices', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('billing_account_id')->constrained()->cascadeOnDelete();
            $table->string('invoice_number');
            $table->string('currency', 3)->default('BDT');
            $table->unsignedBigInteger('total_minor')->default(0);
            $table->unsignedBigInteger('amount_paid_minor')->default(0);
            $table->string('status', 24)->default('issued');
            $table->timestamp('issued_at');
            $table->timestamp('due_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['billing_account_id', 'invoice_number']);
            $table->index(['status', 'due_at']);
        });

        Schema::create('invoice_items', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('invoice_id')->constrained()->cascadeOnDelete();
            $table->string('description');
            $table->unsignedBigInteger('quantity')->default(1);
            $table->unsignedBigInteger('unit_price_minor')->default(0);
            $table->unsignedBigInteger('tax_minor')->default(0);
            $table->unsignedBigInteger('total_minor')->default(0);
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['invoice_id']);
        });

        Schema::create('tax_rates', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->unsignedInteger('rate_basis_points');
            $table->string('currency', 3)->default('BDT');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('invoice_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('patient_id')->constrained()->restrictOnDelete();
            $table->string('provider_reference')->nullable();
            $table->string('idempotency_key')->nullable();
            $table->unsignedBigInteger('amount_minor');
            $table->string('currency', 3)->default('BDT');
            $table->string('status', 24)->default('pending');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique('idempotency_key');
            $table->index(['patient_id', 'status']);
        });

        Schema::create('payment_provider_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('payment_id')->constrained()->cascadeOnDelete();
            $table->string('event_type');
            $table->json('payload')->nullable();
            $table->timestamp('occurred_at');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['payment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_provider_events');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('tax_rates');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('billing_accounts');
    }
};
