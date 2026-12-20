<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The public profile and directory columns the MVP pages read.
 *
 * Everything here is nullable or has a default, so no existing row changes
 * meaning and no existing insert breaks.
 *
 * Doctor gender is stored as `public_gender`, not on the professional's private
 * record: it is empty unless the professional chooses to publish it, and only
 * then is it shown or filterable.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('professionals', function (Blueprint $table): void {
            $table->text('bio')->nullable();
            $table->string('qualifications_summary', 300)->nullable();
            $table->unsignedSmallInteger('practice_since_year')->nullable();
            $table->string('public_gender', 16)->nullable();
            $table->foreignUuid('photo_media_id')->nullable()->constrained('media_assets')->restrictOnDelete();
        });

        Schema::table('specialties', function (Blueprint $table): void {
            $table->text('description')->nullable();
            $table->string('icon_key', 40)->nullable();
            $table->text('search_terms')->nullable();
            $table->foreignUuid('parent_id')->nullable()->constrained('specialties')->restrictOnDelete();
            $table->unsignedSmallInteger('position')->nullable();
        });

        Schema::table('professional_specialties', function (Blueprint $table): void {
            $table->boolean('is_primary')->default(false);
        });

        // SQLite rebuilds the whole table when a foreign key is added, and that rebuild
        // loses the definition of raw-SQL expression indexes. `prof_cred_one_verified_idx`
        // is one, and it carries a real rule: only one verified claim per licence. So on
        // SQLite these columns go in with plain ALTER TABLE, which never rebuilds; Postgres
        // adds them with their foreign keys.
        if (DB::getDriverName() === 'pgsql') {
            Schema::table('professional_credentials', function (Blueprint $table): void {
                $table->foreignUuid('document_id')->nullable()->constrained('documents')->restrictOnDelete();
                $table->timestampTz('verified_at')->nullable();
                $table->foreignUuid('verified_by')->nullable()->constrained('users')->restrictOnDelete();
            });
        } else {
            DB::statement('ALTER TABLE professional_credentials ADD COLUMN document_id varchar NULL');
            DB::statement('ALTER TABLE professional_credentials ADD COLUMN verified_at datetime NULL');
            DB::statement('ALTER TABLE professional_credentials ADD COLUMN verified_by integer NULL');
        }

        Schema::table('healthcare_organizations', function (Blueprint $table): void {
            $table->string('summary', 500)->nullable();
            $table->foreignUuid('logo_media_id')->nullable()->constrained('media_assets')->restrictOnDelete();
            $table->foreignUuid('cover_media_id')->nullable()->constrained('media_assets')->restrictOnDelete();
        });

        Schema::table('healthcare_facilities', function (Blueprint $table): void {
            $table->string('phone', 32)->nullable();
            $table->jsonb('opening_hours')->nullable();
            $table->boolean('open_24_hours')->default(false);
            $table->foreignUuid('area_id')->nullable()->constrained('administrative_areas')->restrictOnDelete();
            $table->string('email', 254)->nullable();
            $table->string('website_url', 500)->nullable();
        });

        Schema::table('service_offerings', function (Blueprint $table): void {
            $table->unsignedBigInteger('price_minor')->nullable();
            $table->char('currency', 3)->nullable();
        });

        Schema::table('encounters', function (Blueprint $table): void {
            $table->foreignUuid('appointment_id')->nullable()->unique()->constrained('appointments')->restrictOnDelete();
        });

        // At most one main specialty per doctor.
        DB::statement('CREATE UNIQUE INDEX professional_specialties_one_primary_unique ON professional_specialties (professional_id) WHERE is_primary');

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE professionals ADD CONSTRAINT professionals_public_gender_check CHECK (public_gender IS NULL OR public_gender IN ('female', 'male', 'other'))");
            DB::statement('ALTER TABLE professionals ADD CONSTRAINT professionals_practice_year_check CHECK (practice_since_year IS NULL OR practice_since_year BETWEEN 1900 AND 2100)');
            DB::statement('ALTER TABLE specialties ADD CONSTRAINT specialties_parent_check CHECK (parent_id IS NULL OR parent_id <> id)');
            DB::statement('ALTER TABLE healthcare_facilities ADD CONSTRAINT healthcare_facilities_phone_check CHECK (phone IS NULL OR phone ~ \'^\\+?[0-9][0-9 ()-]{4,31}$\')');
            DB::statement("ALTER TABLE healthcare_facilities ADD CONSTRAINT healthcare_facilities_website_check CHECK (website_url IS NULL OR website_url ~ '^https://')");
            DB::statement('ALTER TABLE healthcare_facilities ADD CONSTRAINT healthcare_facilities_hours_check CHECK (open_24_hours = false OR opening_hours IS NULL)');
            DB::statement('ALTER TABLE service_offerings ADD CONSTRAINT service_offerings_price_check CHECK (price_minor IS NULL OR price_minor >= 0)');
            DB::statement('ALTER TABLE service_offerings ADD CONSTRAINT service_offerings_currency_check CHECK ((price_minor IS NULL) = (currency IS NULL))');
            DB::statement('ALTER TABLE professional_credentials ADD CONSTRAINT professional_credentials_verified_check CHECK ((verified_at IS NULL) = (verified_by IS NULL))');
        }
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS professional_specialties_one_primary_unique');

        // SQLite rebuilds the table when a column is dropped and fails while a unique
        // index still names that column, so the constraint/index goes first.
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE encounters DROP CONSTRAINT IF EXISTS encounters_appointment_id_unique');
        } else {
            DB::statement('DROP INDEX IF EXISTS encounters_appointment_id_unique');
        }
        Schema::table('encounters', fn (Blueprint $table) => $table->dropConstrainedForeignId('appointment_id'));

        Schema::table('service_offerings', fn (Blueprint $table) => $table->dropColumn(['price_minor', 'currency']));

        Schema::table('healthcare_facilities', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('area_id');
            $table->dropColumn(['phone', 'opening_hours', 'open_24_hours', 'email', 'website_url']);
        });

        Schema::table('healthcare_organizations', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('logo_media_id');
            $table->dropConstrainedForeignId('cover_media_id');
            $table->dropColumn('summary');
        });

        if (DB::getDriverName() === 'pgsql') {
            Schema::table('professional_credentials', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('document_id');
                $table->dropConstrainedForeignId('verified_by');
                $table->dropColumn('verified_at');
            });
        } else {
            DB::statement('ALTER TABLE professional_credentials DROP COLUMN document_id');
            DB::statement('ALTER TABLE professional_credentials DROP COLUMN verified_at');
            DB::statement('ALTER TABLE professional_credentials DROP COLUMN verified_by');
        }

        Schema::table('professional_specialties', fn (Blueprint $table) => $table->dropColumn('is_primary'));

        Schema::table('specialties', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('parent_id');
            $table->dropColumn(['description', 'icon_key', 'search_terms', 'position']);
        });

        Schema::table('professionals', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('photo_media_id');
            $table->dropColumn(['bio', 'qualifications_summary', 'practice_since_year', 'public_gender']);
        });
    }
};
