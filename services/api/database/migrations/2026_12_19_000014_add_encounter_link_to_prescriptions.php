<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The prescriptions create migration on work/backend already adds this column.
        if (Schema::hasColumn('prescriptions', 'encounter_id')) {
            return;
        }

        Schema::table('prescriptions', function (Blueprint $table): void {
            $table->foreignUuid('encounter_id')->nullable()->index()->constrained('encounters')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('encounter_id');
        });
    }
};
