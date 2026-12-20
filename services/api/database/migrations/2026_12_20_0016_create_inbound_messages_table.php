<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Inbound message store (gap G-19, Slice 29).
 *
 * One row per message a connected external system sent, whatever became of it: the channel-agnostic record beside
 * exchange_transactions. The raw message is encrypted and kept only while a replay could still help.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inbound_messages', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('connection_id')->constrained('system_connections')->restrictOnDelete();
            $table->string('message_key', 128);
            $table->string('channel', 24);
            $table->string('message_type', 64)->nullable();
            $table->char('payload_digest', 64);
            $table->longText('payload')->nullable();
            $table->string('status', 16);
            $table->string('error_code', 64)->nullable();
            $table->text('error_detail')->nullable();
            $table->unsignedInteger('attempts')->default(0);
            $table->foreignUuid('exchange_id')->nullable()->constrained('exchange_transactions')->restrictOnDelete();
            $table->uuid('correlation_id');
            $table->timestampTz('received_at');
            $table->timestampTz('processed_at')->nullable();
            $table->timestampsTz();
            $table->unique(['connection_id', 'message_key']);
            $table->index(['connection_id', 'received_at']);
            $table->index(['status']);
            $table->index(['exchange_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE inbound_messages ADD CONSTRAINT inbound_messages_channel_check CHECK (channel IN ('fhir_r4', 'hl7_v2', 'json'))");
            DB::statement("ALTER TABLE inbound_messages ADD CONSTRAINT inbound_messages_status_check CHECK (status IN ('received', 'processed', 'failed'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('inbound_messages');
    }
};
