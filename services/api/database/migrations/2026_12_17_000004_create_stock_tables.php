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
        Schema::create('products', function (Blueprint $table): void {
            $this->base($table, 'active');
            $table->foreignUuid('workspace_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignUuid('medication_id')->nullable()->index()->constrained('medication_catalog')->restrictOnDelete();
            $table->string('code', 64);
            $table->string('name', 255);
            $table->string('category', 16);
            $table->string('unit', 32);
            $table->boolean('requires_batch')->default(false);
            $table->boolean('requires_cold_chain')->default(false);
            $table->unique(['workspace_id', 'code']);
        });
        Schema::create('warehouses', function (Blueprint $table): void {
            $this->base($table, 'active');
            $table->foreignUuid('workspace_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('facility_id')->nullable()->index()->constrained('healthcare_facilities')->restrictOnDelete();
            $table->string('code', 32);
            $table->string('name', 150);
            $table->string('warehouse_type', 16);
            $table->unique(['workspace_id', 'code']);
        });
        Schema::create('product_batches', function (Blueprint $table): void {
            $this->base($table, 'available');
            $table->foreignUuid('product_id')->constrained()->restrictOnDelete();
            $table->string('lot_number', 64);
            $table->string('manufacturer', 200)->nullable();
            $table->date('manufactured_on')->nullable();
            $table->date('expires_on')->nullable()->index();
        });
        Schema::create('stock_movements', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('warehouse_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('batch_id')->constrained('product_batches')->restrictOnDelete();
            $table->decimal('quantity_delta', 18, 6);
            $table->string('movement_type', 16);
            $table->string('reason_code', 64)->nullable();
            $table->string('source_type', 64)->nullable();
            $table->uuid('source_id')->nullable();
            $table->foreignUuid('moved_by')->index()->constrained('users')->restrictOnDelete();
            $table->timestamp('occurred_at');
            $table->string('idempotency_key', 128);
            $table->timestamp('created_at')->nullable();
            $table->unique(['warehouse_id', 'idempotency_key']);
            $table->index(['batch_id', 'occurred_at']);
        });
        $this->balances();
        Schema::create('stock_counts', function (Blueprint $table): void {
            $this->base($table, 'draft');
            $table->foreignUuid('warehouse_id')->index()->constrained()->restrictOnDelete();
            $table->date('counted_on');
            $table->foreignUuid('counted_by')->index()->constrained('users')->restrictOnDelete();
            $table->foreignUuid('approved_by')->nullable()->index()->constrained('users')->restrictOnDelete();
        });
        Schema::create('stock_count_items', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('count_id')->constrained('stock_counts')->restrictOnDelete();
            $table->foreignUuid('batch_id')->index()->constrained('product_batches')->restrictOnDelete();
            $table->decimal('expected_quantity', 18, 6);
            $table->decimal('counted_quantity', 18, 6);
            $table->foreignUuid('movement_id')->nullable()->index()->constrained('stock_movements')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['count_id', 'batch_id']);
        });
        Schema::table('medication_dispenses', function (Blueprint $table): void {
            $table->foreignUuid('stock_movement_id')->nullable()->index()->constrained()->restrictOnDelete();
            $table->foreignUuid('batch_id')->nullable()->index()->constrained('product_batches')->restrictOnDelete();
        });

        // An empty workspace or manufacturer counts as equal to another empty one.
        DB::statement('CREATE UNIQUE INDEX products_shared_code_unique ON products (code) WHERE workspace_id IS NULL');
        DB::statement("CREATE UNIQUE INDEX product_batches_lot_unique ON product_batches (product_id, lot_number, (coalesce(manufacturer, '')))");
        DB::statement("CREATE UNIQUE INDEX stock_counts_one_open_unique ON stock_counts (warehouse_id) WHERE status IN ('draft', 'submitted')");

        if (DB::getDriverName() === 'pgsql') {
            foreach ([
                'products_category_check' => ['products', "category IN ('medicine', 'consumable', 'equipment', 'reagent', 'other')"],
                'products_status_check' => ['products', "status IN ('active', 'retired')"],
                'products_batch_check' => ['products', "category <> 'medicine' OR requires_batch"],
                'warehouses_type_check' => ['warehouses', "warehouse_type IN ('main', 'pharmacy', 'ward', 'cold_store')"],
                'warehouses_status_check' => ['warehouses', "status IN ('active', 'closed')"],
                'product_batches_status_check' => ['product_batches', "status IN ('available', 'quarantine', 'recalled', 'expired')"],
                'product_batches_dates_check' => ['product_batches', 'expires_on > manufactured_on'],
                'stock_movements_type_check' => ['stock_movements', "movement_type IN ('receipt', 'dispense', 'transfer_out', 'transfer_in', 'distribution', 'return', 'adjustment', 'disposal')"],
                'stock_movements_quantity_check' => ['stock_movements', 'quantity_delta <> 0'],
                'stock_movements_reason_check' => ['stock_movements', "movement_type NOT IN ('adjustment', 'disposal') OR reason_code IS NOT NULL"],
                'stock_counts_status_check' => ['stock_counts', "status IN ('draft', 'submitted', 'approved', 'cancelled')"],
                'stock_counts_approved_check' => ['stock_counts', "approved_by <> counted_by AND (status <> 'approved' OR approved_by IS NOT NULL)"],
                'stock_count_items_quantity_check' => ['stock_count_items', 'counted_quantity >= 0'],
            ] as $name => [$table, $rule]) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$rule})");
            }
            DB::statement('CREATE TRIGGER preserve_stock_movements BEFORE UPDATE OR DELETE ON stock_movements FOR EACH ROW EXECUTE FUNCTION reject_evidence_change()');
        }
    }

    public function down(): void
    {
        Schema::table('medication_dispenses', function (Blueprint $table): void {
            $table->dropIndex(['stock_movement_id']);
            $table->dropIndex(['batch_id']);
            $table->dropConstrainedForeignId('stock_movement_id');
            $table->dropConstrainedForeignId('batch_id');
        });
        foreach (['stock_count_items', 'stock_counts', 'stock_balances', 'stock_movements', 'product_batches', 'warehouses', 'products'] as $table) {
            Schema::dropIfExists($table);
        }
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP FUNCTION IF EXISTS apply_stock_movement()');
        }
    }

    /** The database adds every movement to the balance, so the two can never differ and stock never goes below zero. */
    private function balances(): void
    {
        Schema::create('stock_balances', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('warehouse_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('batch_id')->index()->constrained('product_batches')->restrictOnDelete();
            $table->decimal('quantity', 18, 6);
            $table->timestamps();
            $table->unique(['warehouse_id', 'batch_id']);
        });
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE stock_balances ADD CONSTRAINT stock_balances_quantity_check CHECK (quantity >= 0)');
            DB::unprepared(<<<'SQL'
                CREATE OR REPLACE FUNCTION apply_stock_movement() RETURNS trigger LANGUAGE plpgsql AS $$
                BEGIN
                    INSERT INTO stock_balances (id, warehouse_id, batch_id, quantity, created_at, updated_at)
                    VALUES (gen_random_uuid(), NEW.warehouse_id, NEW.batch_id, 0, now() AT TIME ZONE 'UTC', now() AT TIME ZONE 'UTC')
                    ON CONFLICT (warehouse_id, batch_id) DO NOTHING;
                    UPDATE stock_balances SET quantity = quantity + NEW.quantity_delta, updated_at = now() AT TIME ZONE 'UTC'
                    WHERE warehouse_id = NEW.warehouse_id AND batch_id = NEW.batch_id;
                    RETURN NEW;
                END;
                $$
                SQL);
            DB::statement('CREATE TRIGGER apply_stock_movement AFTER INSERT ON stock_movements FOR EACH ROW EXECUTE FUNCTION apply_stock_movement()');

            return;
        }
        // SQLite is used only by the tests. It keeps fractions as floats, so the sum is rounded.
        DB::unprepared(<<<'SQL'
            CREATE TRIGGER apply_stock_movement AFTER INSERT ON stock_movements BEGIN
                INSERT OR IGNORE INTO stock_balances (id, warehouse_id, batch_id, quantity, created_at, updated_at)
                VALUES (lower(hex(randomblob(4)) || '-' || hex(randomblob(2)) || '-4' || substr(hex(randomblob(2)), 2) || '-a' || substr(hex(randomblob(2)), 2) || '-' || hex(randomblob(6))),
                    NEW.warehouse_id, NEW.batch_id, 0, datetime('now'), datetime('now'));
                UPDATE stock_balances SET quantity = round(quantity + NEW.quantity_delta, 6), updated_at = datetime('now')
                WHERE warehouse_id = NEW.warehouse_id AND batch_id = NEW.batch_id;
            END
            SQL);
    }

    private function base(Blueprint $table, string $status): void
    {
        $table->uuid('id')->primary();
        $table->string('status', 16)->default($status);
        $table->unsignedInteger('version')->default(1);
        $table->timestamps();
    }
};
