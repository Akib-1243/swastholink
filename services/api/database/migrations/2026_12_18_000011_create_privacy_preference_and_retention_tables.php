<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_holds', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('scope_id')->constrained('retention_rules')->cascadeOnDelete();
            $table->string('reason', 255);
            $table->timestamp('placed_at');
            $table->timestamp('released_at')->nullable();
            $table->timestamps();
            $table->index(['scope_id', 'released_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_holds');
    }
};
