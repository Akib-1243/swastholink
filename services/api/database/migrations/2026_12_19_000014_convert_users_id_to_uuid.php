<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Converts `users.id` from bigint to uuid, preserving every row.
 *
 * The design documents declare `users.id` as uuid, and every other model in the
 * codebase already uses a uuid primary key. The base migrations now declare
 * `users.id` as uuid, so a fresh database needs no conversion: this migration
 * detects that and only creates the `legacy_user_ids` lookup table.
 *
 * A database that was migrated before that change still has bigint, and there
 * the conversion runs. It is driven by the live catalog rather than a hardcoded
 * list, so it adapts to whatever FKs, indexes, constraints, views and triggers
 * actually exist. Postgres DDL is transactional, so a failure rolls the whole
 * thing back.
 *
 * `legacy_user_ids` keeps the old numeric id next to the new uuid so audit
 * history recorded before the change can still be resolved.
 */
return new class extends Migration
{
    public function up(): void
    {
        $converting = $this->needsConversion();

        if (! Schema::hasTable('legacy_user_ids')) {
            Schema::create('legacy_user_ids', function (Blueprint $table) use ($converting) {
                $table->bigInteger('legacy_id')->primary();
                $table->uuid('user_id')->unique();

                // The FK is added after the conversion: it cannot reference a
                // column that is about to change type.
                if (! $converting) {
                    $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                }
            });
        }

        if ($converting) {
            $this->convert();
        }

        $this->addLegacyForeignKey();
    }

    public function down(): void
    {
        // The numeric ids cannot be recovered for rows created after the change,
        // so users.id stays uuid, while the lookup table created here is removed
        // so earlier migrations can drop `users` cleanly during rollback.
        Schema::dropIfExists('legacy_user_ids');
    }

    /** True only on Postgres, and only while users.id is still bigint. */
    private function needsConversion(): bool
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return false;
        }

        $type = DB::selectOne(
            "select data_type from information_schema.columns
             where table_schema = 'public' and table_name = 'users' and column_name = 'id'"
        );

        return $type !== null && $type->data_type === 'bigint';
    }

    private function convert(): void
    {
        // Every column that points at users.id, plus the two that point at it
        // without a foreign key.
        $fks = DB::select(
            "select c.conname as name, c.conrelid::regclass::text as table_name,
                    a.attname as column_name, pg_get_constraintdef(c.oid) as definition
             from pg_constraint c
             join pg_attribute a on a.attrelid = c.conrelid and a.attnum = any(c.conkey)
             where c.contype = 'f' and c.confrelid = 'users'::regclass
               and c.connamespace = 'public'::regnamespace
             order by 2, 3"
        );

        $columns = [];
        foreach ($fks as $fk) {
            $columns[$fk->table_name][] = $fk->column_name;
        }

        foreach ([['sessions', 'user_id'], ['idempotency_keys', 'actor_id']] as [$table, $column]) {
            if ($this->columnType($table, $column) === 'bigint') {
                $columns[$table][] = $column;
            }
        }

        $tables = array_keys($columns);
        sort($tables);

        $this->guardAgainstOrphans($columns);

        // Append-only triggers reject the UPDATE that remaps the values.
        $triggers = [];
        foreach (DB::select(
            "select tgrelid::regclass::text as table_name, tgname as name, pg_get_triggerdef(t.oid) as definition
             from pg_trigger t where not t.tgisinternal"
        ) as $trigger) {
            if (in_array($trigger->table_name, $tables, true)) {
                $triggers[] = $trigger;
            }
        }

        // A view over an affected table blocks the column change.
        $views = [];
        foreach (DB::select("select viewname as name, definition from pg_views where schemaname = 'public'") as $view) {
            foreach ($tables as $table) {
                if (preg_match('/\b'.preg_quote($table, '/').'\b/', $view->definition) === 1) {
                    $views[] = $view;
                    break;
                }
            }
        }

        // Constraints and indexes that mention a user column go with the column.
        $constraints = [];
        foreach (DB::select(
            "select conname as name, conrelid::regclass::text as table_name,
                    contype as type, pg_get_constraintdef(oid) as definition
             from pg_constraint
             where contype in ('p', 'u') and connamespace = 'public'::regnamespace"
        ) as $constraint) {
            if ($constraint->table_name !== 'users'
                && isset($columns[$constraint->table_name])
                && $this->mentions($constraint->definition, $columns[$constraint->table_name])) {
                $constraints[] = $constraint;
            }
        }

        $backed = array_merge(
            array_map(fn ($fk) => $fk->name, $fks),
            array_map(fn ($c) => $c->name, $constraints),
            ['users_pkey'],
        );

        $indexes = [];
        foreach (DB::select("select tablename as table_name, indexname as name, indexdef as definition from pg_indexes where schemaname = 'public'") as $index) {
            if (isset($columns[$index->table_name])
                && ! in_array($index->name, $backed, true)
                && $this->mentions($index->definition, $columns[$index->table_name])) {
                $indexes[] = $index;
            }
        }

        // NOT NULL has to be reapplied after the column is recreated.
        $notNull = [];
        foreach ($columns as $table => $names) {
            foreach ($names as $column) {
                if ($this->isNotNull($table, $column)) {
                    $notNull[] = [$table, $column];
                }
            }
        }

        DB::statement('INSERT INTO legacy_user_ids (legacy_id, user_id) SELECT id, gen_random_uuid() FROM users ORDER BY id');

        foreach ($triggers as $trigger) {
            DB::statement('DROP TRIGGER IF EXISTS '.$this->quote($trigger->name).' ON '.$this->quote($trigger->table_name));
        }
        foreach ($views as $view) {
            DB::statement('DROP VIEW IF EXISTS '.$this->quote($view->name));
        }
        foreach ($fks as $fk) {
            DB::statement('ALTER TABLE '.$this->quote($fk->table_name).' DROP CONSTRAINT IF EXISTS '.$this->quote($fk->name));
        }
        foreach ($constraints as $constraint) {
            DB::statement('ALTER TABLE '.$this->quote($constraint->table_name).' DROP CONSTRAINT IF EXISTS '.$this->quote($constraint->name));
        }
        foreach ($indexes as $index) {
            DB::statement('DROP INDEX IF EXISTS '.$this->quote($index->name));
        }

        // users.id itself.
        DB::statement('ALTER TABLE users DROP CONSTRAINT users_pkey');
        $this->swapToUuid('users', 'id', 'UPDATE users u SET id_uuid = m.user_id FROM legacy_user_ids m WHERE m.legacy_id = u.id');
        DB::statement('ALTER TABLE users ALTER COLUMN id SET NOT NULL');
        DB::statement('ALTER TABLE users ADD PRIMARY KEY (id)');

        // Every referencing column, remapping its values through the lookup.
        foreach ($tables as $table) {
            foreach ($columns[$table] as $column) {
                $this->swapToUuid(
                    $table,
                    $column,
                    'UPDATE '.$this->quote($table).' t SET '.$this->quote($column.'_uuid')
                        .' = m.user_id FROM legacy_user_ids m WHERE m.legacy_id = t.'.$this->quote($column)
                );
            }
        }

        foreach ($notNull as [$table, $column]) {
            DB::statement('ALTER TABLE '.$this->quote($table).' ALTER COLUMN '.$this->quote($column).' SET NOT NULL');
        }
        foreach ($fks as $fk) {
            DB::statement('ALTER TABLE '.$this->quote($fk->table_name).' ADD CONSTRAINT '.$this->quote($fk->name).' '.$fk->definition);
        }
        foreach ($constraints as $constraint) {
            DB::statement('ALTER TABLE '.$this->quote($constraint->table_name).' ADD CONSTRAINT '.$this->quote($constraint->name).' '.$constraint->definition);
        }
        foreach ($indexes as $index) {
            DB::statement($index->definition);
        }
        foreach ($views as $view) {
            DB::statement('CREATE VIEW '.$this->quote($view->name).' AS '.$view->definition);
        }
        foreach ($triggers as $trigger) {
            DB::statement($trigger->definition);
        }
    }

    /** Adds the column as uuid beside the old one, copies, drops, renames. */
    private function swapToUuid(string $table, string $column, string $copy): void
    {
        DB::statement('ALTER TABLE '.$this->quote($table).' ADD COLUMN '.$this->quote($column.'_uuid').' uuid');
        DB::statement($copy);
        DB::statement('ALTER TABLE '.$this->quote($table).' DROP COLUMN '.$this->quote($column));
        DB::statement('ALTER TABLE '.$this->quote($table).' RENAME COLUMN '.$this->quote($column.'_uuid').' TO '.$this->quote($column));
    }

    /**
     * A value that matches no user cannot become a uuid, and a NOT NULL column
     * would fail with an opaque error. Say what is wrong instead.
     */
    private function guardAgainstOrphans(array $columns): void
    {
        foreach ($columns as $table => $names) {
            foreach ($names as $column) {
                $orphans = DB::selectOne(
                    'select count(*) as total from '.$this->quote($table).' t
                     where t.'.$this->quote($column).' is not null
                       and not exists (select 1 from users u where u.id = t.'.$this->quote($column).')'
                );

                if ((int) $orphans->total > 0) {
                    throw new RuntimeException(
                        "Cannot convert users.id to uuid: {$table}.{$column} has {$orphans->total} row(s) "
                        .'pointing at a user that does not exist. Resolve them first.'
                    );
                }
            }
        }
    }

    private function addLegacyForeignKey(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        $exists = DB::selectOne(
            "select 1 from pg_constraint
             where conname = 'legacy_user_ids_user_id_foreign' and connamespace = 'public'::regnamespace"
        );

        if ($exists === null) {
            DB::statement(
                'ALTER TABLE legacy_user_ids ADD CONSTRAINT legacy_user_ids_user_id_foreign
                 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE'
            );
        }
    }

    private function mentions(string $definition, array $columns): bool
    {
        foreach ($columns as $column) {
            if (preg_match('/\b'.preg_quote($column, '/').'\b/', $definition) === 1) {
                return true;
            }
        }

        return false;
    }

    private function columnType(string $table, string $column): ?string
    {
        $row = DB::selectOne(
            "select data_type from information_schema.columns
             where table_schema = 'public' and table_name = ? and column_name = ?",
            [$table, $column]
        );

        return $row?->data_type;
    }

    private function isNotNull(string $table, string $column): bool
    {
        $row = DB::selectOne(
            "select is_nullable from information_schema.columns
             where table_schema = 'public' and table_name = ? and column_name = ?",
            [$table, $column]
        );

        return $row !== null && $row->is_nullable === 'NO';
    }

    private function quote(string $identifier): string
    {
        return '"'.str_replace('"', '""', $identifier).'"';
    }
};
