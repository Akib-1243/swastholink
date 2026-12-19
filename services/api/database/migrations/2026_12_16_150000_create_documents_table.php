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
        Schema::create('documents', function (Blueprint $table): void {
            $table->foreignUuid('id')->primary()->constrained('private_object_writes')->restrictOnDelete();
            $table->foreignUuid('patient_id')->index()->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('uploaded_by')->index()->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->string('document_type', 64)->default('other');
            $table->string('storage_disk', 24);
            $table->string('storage_key')->unique();
            $table->string('content_type', 100);
            $table->unsignedBigInteger('size_bytes');
            $table->char('sha256', 64);
            $table->string('scan_status', 16)->default('pending');
            $table->string('status', 16)->default('active');
            $table->date('captured_on')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE documents ADD CONSTRAINT documents_scan_status_check CHECK (scan_status IN ('pending', 'clean', 'infected', 'failed'))");
            DB::statement("ALTER TABLE documents ADD CONSTRAINT documents_status_check CHECK (status IN ('active', 'archived'))");
            DB::statement('ALTER TABLE documents ADD CONSTRAINT documents_size_check CHECK (size_bytes > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
