<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->string('display_name', 150);
            $table->date('birth_date')->nullable();
            $table->string('administrative_gender', 32)->nullable();
            $table->string('status', 32)->default('active');
            $table->timestamps();
        });

        Schema::create('professionals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('profession_code', 64);
            $table->string('public_name', 150);
            $table->string('publication_status', 32)->default('draft');
            $table->timestamps();
        });

        Schema::create('professional_credentials', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('professional_id')->constrained('professionals')->cascadeOnDelete();
            $table->string('issuer', 150);
            $table->string('credential_type', 64);
            $table->string('identifier', 120);
            $table->string('status', 32)->default('pending');
            $table->timestamps();
            $table->index('professional_id');
        });

        Schema::create('healthcare_organizations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('organization_id')->unique()->constrained('organizations')->cascadeOnDelete();
            $table->string('organization_type', 64);
            $table->string('publication_status', 32)->default('draft');
            $table->timestamps();
        });

        Schema::create('healthcare_facilities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('healthcare_organization_id')->constrained('healthcare_organizations')->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('city', 100)->nullable();
            $table->string('status', 32)->default('active');
            $table->timestamps();
            $table->index('healthcare_organization_id');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE patients ADD CONSTRAINT patients_status_check CHECK (status IN ('active', 'inactive', 'suspended', 'revoked'))");
            DB::statement("ALTER TABLE professionals ADD CONSTRAINT professionals_pub_status_check CHECK (publication_status IN ('draft', 'published', 'suspended'))");
            DB::statement("ALTER TABLE professional_credentials ADD CONSTRAINT prof_cred_status_check CHECK (status IN ('unverified', 'pending', 'verified', 'rejected', 'revoked'))");
            DB::statement("ALTER TABLE healthcare_organizations ADD CONSTRAINT hc_org_pub_status_check CHECK (publication_status IN ('draft', 'published', 'suspended'))");
            DB::statement("ALTER TABLE healthcare_facilities ADD CONSTRAINT hc_fac_status_check CHECK (status IN ('active', 'inactive', 'suspended', 'revoked'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('healthcare_facilities');
        Schema::dropIfExists('healthcare_organizations');
        Schema::dropIfExists('professional_credentials');
        Schema::dropIfExists('professionals');
        Schema::dropIfExists('patients');
    }
};
