<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Public pictures for the MVP.
 *
 * A media asset never holds bytes. It points at a private `documents` row and
 * becomes visible only once it is published, so the storage bucket stays
 * private and a picture can be withdrawn by flipping one column.
 *
 * `documents` is widened first. A doctor's photo or an organization's logo
 * belongs to no patient, so `patient_id` has to become optional and the owning
 * workspace has to be storable. Both changes only widen what is accepted, so
 * every existing row and every existing insert keeps working.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table): void {
            $table->foreignUuid('workspace_id')->nullable()->index()->constrained('workspaces')->restrictOnDelete();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE documents ALTER COLUMN patient_id DROP NOT NULL');
            DB::statement('ALTER TABLE documents ADD CONSTRAINT documents_owner_check CHECK (num_nonnulls(patient_id, workspace_id) > 0)');
        } elseif (DB::getDriverName() === 'sqlite') {
            // SQLite cannot drop NOT NULL in place. `documents` carries only plain
            // Laravel indexes, so rebuilding the table is safe here; a table with
            // raw-SQL expression indexes would lose them (see migration 000011).
            DB::statement('PRAGMA foreign_keys = OFF');
            // Every column, default and foreign key of the original table is
            // reproduced; only patient_id loses NOT NULL and workspace_id is added.
            DB::statement(<<<'SQL'
                CREATE TABLE documents_rebuilt (
                    id varchar NOT NULL PRIMARY KEY REFERENCES private_object_writes(id) ON DELETE RESTRICT,
                    patient_id varchar REFERENCES patients(id) ON DELETE RESTRICT,
                    uploaded_by integer NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
                    title varchar NOT NULL,
                    document_type varchar NOT NULL DEFAULT 'other',
                    storage_disk varchar NOT NULL,
                    storage_key varchar NOT NULL,
                    content_type varchar NOT NULL,
                    size_bytes integer NOT NULL,
                    sha256 varchar NOT NULL,
                    scan_status varchar NOT NULL DEFAULT 'pending',
                    status varchar NOT NULL DEFAULT 'active',
                    captured_on date,
                    version integer NOT NULL DEFAULT 1,
                    created_at datetime,
                    updated_at datetime,
                    workspace_id varchar REFERENCES workspaces(id) ON DELETE RESTRICT,
                    CONSTRAINT documents_owner_check CHECK (patient_id IS NOT NULL OR workspace_id IS NOT NULL)
                )
            SQL);
            DB::statement('INSERT INTO documents_rebuilt (id, patient_id, uploaded_by, title, document_type, storage_disk, storage_key, content_type, size_bytes, sha256, scan_status, status, captured_on, version, created_at, updated_at, workspace_id) SELECT id, patient_id, uploaded_by, title, document_type, storage_disk, storage_key, content_type, size_bytes, sha256, scan_status, status, captured_on, version, created_at, updated_at, workspace_id FROM documents');
            DB::statement('DROP TABLE documents');
            DB::statement('ALTER TABLE documents_rebuilt RENAME TO documents');
            DB::statement('CREATE UNIQUE INDEX documents_storage_key_unique ON documents (storage_key)');
            DB::statement('CREATE INDEX documents_patient_id_index ON documents (patient_id)');
            DB::statement('CREATE INDEX documents_uploaded_by_index ON documents (uploaded_by)');
            DB::statement('CREATE INDEX documents_workspace_id_index ON documents (workspace_id)');
            DB::statement('PRAGMA foreign_keys = ON');
        }

        Schema::create('media_assets', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            // One asset per stored file, so the same bytes cannot be published twice.
            $table->foreignUuid('document_id')->unique()->constrained('documents')->restrictOnDelete();
            $table->string('alt_text', 300);
            $table->string('credit', 200)->nullable();
            $table->string('publication_status', 16)->default('draft');
            $table->string('purpose', 16);
            $table->unsignedInteger('width_px')->nullable();
            $table->unsignedInteger('height_px')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['publication_status', 'purpose']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE media_assets ADD CONSTRAINT media_assets_publication_status_check CHECK (publication_status IN ('draft', 'published', 'archived'))");
            DB::statement("ALTER TABLE media_assets ADD CONSTRAINT media_assets_purpose_check CHECK (purpose IN ('photo', 'logo', 'cover', 'gallery', 'article', 'banner'))");
            // A picture has both dimensions or neither.
            DB::statement('ALTER TABLE media_assets ADD CONSTRAINT media_assets_size_check CHECK (num_nonnulls(width_px, height_px) <> 1)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('media_assets');

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE documents DROP CONSTRAINT IF EXISTS documents_owner_check');
            // Refuses to run while any document has no patient; delete those rows first.
            DB::statement('ALTER TABLE documents ALTER COLUMN patient_id SET NOT NULL');
        }

        // SQLite rebuilds the table when a column is dropped and fails while an index
        // still names that column, so the index goes first.
        DB::statement('DROP INDEX IF EXISTS documents_workspace_id_index');
        Schema::table('documents', fn (Blueprint $table) => $table->dropConstrainedForeignId('workspace_id'));
    }
};
