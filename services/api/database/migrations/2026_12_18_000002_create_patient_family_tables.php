<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('family_members', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->restrictOnDelete();
            $table->string('display_name');
            $table->string('relationship_type', 32);
            $table->string('phone', 32)->nullable();
            $table->string('email', 255)->nullable();
            $table->boolean('is_emergency_contact')->default(false);
            $table->boolean('is_emergency_primary')->default(false);
            $table->text('notes')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['patient_id', 'revoked_at']);
        });

        Schema::create('patient_delegates', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('family_member_id')->constrained('family_members')->restrictOnDelete();
            $table->foreignUuid('delegate_user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('relationship_type', 32);
            $table->timestamp('valid_from');
            $table->timestamp('valid_until')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['patient_id', 'revoked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_delegates');
        Schema::dropIfExists('family_members');
    }
};
