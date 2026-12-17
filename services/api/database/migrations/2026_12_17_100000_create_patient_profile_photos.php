<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_profile_photos', function (Blueprint $table): void {
            $table->foreignUuid('patient_id')->primary()->constrained('patients')->cascadeOnDelete();
            $table->text('jpeg_base64');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_profile_photos');
    }
};
