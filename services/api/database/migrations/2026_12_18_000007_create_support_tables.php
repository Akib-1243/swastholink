<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('requester_id')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('category', 32);
            $table->string('subject');
            $table->text('body');
            $table->string('status', 24)->default('open');
            $table->string('priority', 16)->default('normal');
            $table->timestamp('resolved_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['requester_id', 'status']);
        });

        Schema::create('support_messages', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('support_ticket_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('author_user_id')->constrained('users')->restrictOnDelete();
            $table->text('body');
            $table->timestamp('sent_at');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['support_ticket_id', 'sent_at']);
        });

        Schema::create('contact_messages', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('support_ticket_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignUuid('sender_user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('name');
            $table->string('email', 255);
            $table->string('category', 32)->default('general');
            $table->text('body');
            $table->string('status', 24)->default('received');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['email', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('support_messages');
        Schema::dropIfExists('support_tickets');
    }
};
