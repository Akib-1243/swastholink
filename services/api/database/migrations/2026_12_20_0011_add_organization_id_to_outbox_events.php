<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Organisation scope on outbox events (Slice 18).
 *
 * A null scope is an event that is not tied to one organisation: it still reaches every active subscriber of its
 * type. A scoped event reaches only subscriptions whose connection sits in a workspace of that organisation.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('outbox_events', function (Blueprint $table): void {
            $table->uuid('organization_id')->nullable();
            $table->index('organization_id');
        });
    }

    public function down(): void
    {
        Schema::table('outbox_events', function (Blueprint $table): void {
            $table->dropIndex(['organization_id']);
            $table->dropColumn('organization_id');
        });
    }
};
