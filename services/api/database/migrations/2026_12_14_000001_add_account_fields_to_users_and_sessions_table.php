<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('status', 32)->default('active')->after('password');
            $table->unsignedInteger('session_epoch')->default(1)->after('status');
        });

        Schema::table('sessions', function (Blueprint $table) {
            $table->uuid('revocation_handle')->nullable()->unique()->after('user_id');
            $table->index(['user_id', 'last_activity'], 'sessions_user_last_activity_idx');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_status_check CHECK (status IN ('active', 'suspended', 'closed'))");
            DB::statement('CREATE UNIQUE INDEX users_email_lower_unique ON users (LOWER(email))');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS users_email_lower_unique');
            DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_status_check');
        }

        Schema::table('sessions', function (Blueprint $table) {
            $table->dropIndex('sessions_user_last_activity_idx');
            $table->dropUnique(['revocation_handle']);
            $table->dropColumn('revocation_handle');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['status', 'session_epoch']);
        });
    }
};
