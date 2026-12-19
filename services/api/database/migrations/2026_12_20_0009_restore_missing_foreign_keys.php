<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Restores the foreign keys that the wave migrations did not create on Postgres.
 *
 * The waves were first generated with `$table->uuid('x')->constrained('y')`.
 * On Postgres that adds the column but silently drops the foreign key, because
 * only `foreignUuid()` produces a ForeignIdColumnDefinition that the grammar
 * turns into a constraint. SQLite accepted both, so the test suite could not
 * see the difference.
 *
 * The wave files now use `foreignUuid()`, so a database built from scratch is
 * correct. This migration repairs a database that was migrated while the waves
 * still used `uuid()`: it reads the foreign keys that the migrations should have
 * created from the wave files themselves, and adds the ones that are missing.
 *
 * It is driven by the wave migration source, so it stays correct if the waves
 * are regenerated, and it is a no-op on a database that already has them.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        $missing = 0;
        foreach ($this->expectedForeignKeys() as [$table, $name, $definition]) {
            if ($this->exists($name)) {
                continue;
            }

            DB::statement("ALTER TABLE {$this->quote($table)} ADD CONSTRAINT {$this->quote($name)} {$definition}");
            $missing++;
        }

        if ($missing > 0) {
            $this->info("Added {$missing} foreign key(s) that the wave migrations did not create.");
        }
    }

    public function down(): void
    {
        // These constraints belong to the wave migrations, so they are not
        // removed here: dropping them would undo what the waves declare.
    }

    /**
     * Every foreign key the wave migrations declare, read from their source.
     *
     * @return list<array{0: string, 1: string, 2: string}>
     */
    private function expectedForeignKeys(): array
    {
        $out = [];

        foreach (glob(database_path('migrations/2026_12_20_000*_create_designed_tables_wave_*.php')) ?: [] as $file) {
            $source = file_get_contents($file);
            if ($source === false) {
                continue;
            }

            // The table each Schema::create block belongs to, in source order.
            preg_match_all(
                "/Schema::create\('([a-z_]+)'.*?(?=Schema::create|\z)/s",
                $source,
                $blocks,
                PREG_SET_ORDER
            );

            foreach ($blocks as $block) {
                $table = $block[1];
                $body = $block[0];

                preg_match_all(
                    "/\\\$table->foreignUuid\('([a-z_]+)'\)([^;]*?)->constrained\('([a-z_]+)'\)([^;]*);/s",
                    $body,
                    $columns,
                    PREG_SET_ORDER
                );

                foreach ($columns as $column) {
                    [, $columnName, $between, $target, $after] = $column;

                    $onDelete = match (true) {
                        str_contains($after, 'cascadeOnDelete') => 'CASCADE',
                        str_contains($after, 'nullOnDelete') => 'SET NULL',
                        str_contains($after, 'restrictOnDelete') => 'RESTRICT',
                        str_contains($after, 'noActionOnDelete') => 'NO ACTION',
                        default => 'NO ACTION',
                    };

                    $out[] = [
                        $table,
                        "{$table}_{$columnName}_foreign",
                        "FOREIGN KEY ({$columnName}) REFERENCES {$target}(id) ON DELETE {$onDelete}",
                    ];
                }

                // A self-reference is declared after the table exists.
                preg_match_all(
                    "/Schema::table\('{$table}'.*?\\\$table->foreign\('([a-z_]+)'\)->references\('id'\)->on\('{$table}'\)([^;]*);/s",
                    $source,
                    $self,
                    PREG_SET_ORDER
                );

                foreach ($self as $one) {
                    $onDelete = str_contains($one[2], 'nullOnDelete') ? 'SET NULL' : 'RESTRICT';
                    $out[] = [
                        $table,
                        "{$table}_{$one[1]}_foreign",
                        "FOREIGN KEY ({$one[1]}) REFERENCES {$table}(id) ON DELETE {$onDelete}",
                    ];
                }
            }
        }

        return $out;
    }

    private function exists(string $name): bool
    {
        return DB::selectOne(
            "select 1 from pg_constraint where conname = ? and connamespace = 'public'::regnamespace",
            [$name]
        ) !== null;
    }

    private function quote(string $identifier): string
    {
        return '"'.str_replace('"', '""', $identifier).'"';
    }

    private function info(string $message): void
    {
        if (app()->runningInConsole()) {
            echo $message.PHP_EOL;
        }
    }
};
