<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_workflows', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignUuid('owner_id')->constrained('users')->restrictOnDelete();
            $t->foreignUuid('approved_review_id')->constrained('ai_governance_reviews')->restrictOnDelete();
            $t->string('workflow_key', 64);
            $t->string('fixture', 24);
            $t->json('definition');
            $t->timestampTz('expires_at');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_workflows');
    }
};
