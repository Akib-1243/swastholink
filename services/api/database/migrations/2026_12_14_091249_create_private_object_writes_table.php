<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('private_object_writes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('disk', 24);
            $table->string('object_key')->unique();
            $table->char('sha256', 64);
            $table->unsignedInteger('size');
            $table->string('mime', 32);
            $table->timestampTz('finalized_at')->nullable();
            $table->index(['finalized_at', 'created_at']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('private_object_writes');
    }
};
