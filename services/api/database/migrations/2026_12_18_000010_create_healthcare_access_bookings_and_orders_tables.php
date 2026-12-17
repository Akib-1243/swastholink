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
        Schema::create('service_offerings', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            // The catalogue entry this offering makes available.
            $table->foreignUuid('service_id')->constrained('service_catalog')->restrictOnDelete();
            // The provider that offers it.
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->string('status', 32)->default('active');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['service_id', 'workspace_id']);
            $table->index(['workspace_id', 'status']);
        });

        Schema::create('bookings', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('service_offering_id')->nullable()->constrained('service_offerings')->restrictOnDelete();
            $table->foreignUuid('appointment_id')->nullable()->constrained('appointments')->restrictOnDelete();
            $table->string('status', 32)->default('pending');
            $table->text('patient_note')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['patient_id', 'created_at']);
            $table->index('workspace_id');
        });

        Schema::create('access_orders', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained()->restrictOnDelete();
            $table->timestamp('ordered_at');
            $table->string('currency', 3)->default('BDT');
            $table->unsignedBigInteger('total_minor')->default(0);
            $table->string('status', 32)->default('placed');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['patient_id', 'ordered_at']);
            $table->index('workspace_id');
        });

        Schema::create('access_order_items', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained('access_orders')->cascadeOnDelete();
            $table->foreignUuid('service_id')->nullable()->constrained('service_catalog')->restrictOnDelete();
            $table->string('description');
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedBigInteger('unit_price_minor')->default(0);
            $table->unsignedBigInteger('total_minor')->default(0);
            $table->timestamps();
            $table->index('order_id');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE bookings ADD CONSTRAINT bookings_status_check CHECK (status IN ('pending', 'confirmed', 'cancelled'))");
            DB::statement("ALTER TABLE access_orders ADD CONSTRAINT access_orders_status_check CHECK (status IN ('placed', 'accepted', 'fulfilled', 'cancelled'))");
            DB::statement('ALTER TABLE access_order_items ADD CONSTRAINT access_order_items_quantity_check CHECK (quantity > 0)');
            DB::statement('ALTER TABLE access_order_items ADD CONSTRAINT access_order_items_total_check CHECK (unit_price_minor >= 0 AND total_minor = quantity * unit_price_minor)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('access_order_items');
        Schema::dropIfExists('access_orders');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('service_offerings');
    }
};
