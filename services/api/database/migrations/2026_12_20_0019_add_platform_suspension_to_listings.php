<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Platform reviewers can take one listing off the public site. The mark is separate
 * from the owner's publication status, so the owner cannot lift it by publishing again.
 */
return new class extends Migration
{
    private const array TABLES = ['test_offerings', 'service_offerings', 'healthcare_packages'];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $columns): void {
                $columns->timestampTz('platform_suspended_at')->nullable();
                $columns->string('platform_suspension_reason', 32)->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $columns): void {
                $columns->dropColumn(['platform_suspended_at', 'platform_suspension_reason']);
            });
        }
    }
};
