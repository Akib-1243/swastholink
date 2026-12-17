<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_workflows', function (Blueprint $t) {
            $t->string('audience', 40)->default('admin');
            $t->uuid('conversation_id')->nullable()->index();
            $t->string('feedback', 20)->nullable();
            $t->index(['owner_id', 'audience', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::table('ai_workflows', function (Blueprint $t) {
            $t->dropIndex(['owner_id', 'audience', 'expires_at']);
            $t->dropIndex(['conversation_id']);
            $t->dropColumn(['audience', 'conversation_id', 'feedback']);
        });
    }
};
