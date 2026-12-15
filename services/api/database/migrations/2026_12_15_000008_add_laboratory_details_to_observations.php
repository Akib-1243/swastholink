<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const array COLUMNS = ['value_code_system', 'value_code', 'interpretation', 'reference_range'];

    public function up(): void
    {
        Schema::table('observations', function (Blueprint $table): void {
            $table->string('value_code_system', 32)->nullable();
            $table->string('value_code', 64)->nullable();
            $table->string('interpretation', 16)->nullable();
            $table->string('reference_range', 255)->nullable();
        });
        $this->allowOutcomes("'matched', 'created', 'duplicate', 'skipped', 'rejected'");
    }

    public function down(): void
    {
        DB::table('transformation_outcomes')->where('status', 'skipped')->delete();
        $this->allowOutcomes("'matched', 'created', 'duplicate', 'rejected'");
        Schema::table('observations', fn (Blueprint $table) => $table->dropColumn(self::COLUMNS));
    }

    private function allowOutcomes(string $values): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE transformation_outcomes DROP CONSTRAINT transformation_outcomes_status_check');
            DB::statement("ALTER TABLE transformation_outcomes ADD CONSTRAINT transformation_outcomes_status_check CHECK (status IN ({$values}))");
        }
    }
};
