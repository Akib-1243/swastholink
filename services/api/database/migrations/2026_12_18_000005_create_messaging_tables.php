<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('message_threads', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignUuid('workspace_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('subject');
            $table->string('status', 24)->default('open');
            $table->timestamp('last_message_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['patient_id', 'last_message_at']);
        });

        Schema::create('message_participants', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('message_thread_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('last_read_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['message_thread_id', 'user_id']);
        });

        Schema::create('messages', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('message_thread_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('sender_user_id')->constrained('users')->restrictOnDelete();
            $table->text('body');
            $table->timestamp('sent_at');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['message_thread_id', 'sent_at']);
        });

        Schema::create('message_attachments', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('message_id')->constrained()->cascadeOnDelete();
            $table->string('file_name');
            $table->string('media_type', 128)->nullable();
            $table->unsignedBigInteger('size_bytes')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_attachments');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('message_participants');
        Schema::dropIfExists('message_threads');
    }
};
