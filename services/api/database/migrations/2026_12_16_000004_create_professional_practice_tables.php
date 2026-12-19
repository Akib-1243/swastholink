<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['professions', 'organization_types'] as $list) {
            Schema::create($list, function (Blueprint $table) use ($list): void {
                $table->uuid('id')->primary();
                $table->string('code', 64)->unique();
                $table->string('name', 150);
                $table->string('slug', 150)->unique();
                if ($list === 'professions') {
                    $table->string('regulator_code', 32)->nullable();
                }
                $table->string('status', 16)->default('active');
                $table->unsignedInteger('version')->default(1);
                $table->timestamps();
            });
        }
        // The values the application already uses; the codes match them in upper case.
        $this->fill('professions', ['physician', 'nurse', 'pharmacist', 'dentist', 'lab_specialist', 'allied_health']);
        $this->fill('organization_types', ['hospital', 'clinic', 'diagnostic_center', 'pharmacy', 'laboratory', 'care_provider', 'telehealth']);

        Schema::create('professional_scopes', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('professional_id')->index()->constrained('professionals')->restrictOnDelete();
            $table->foreignUuid('specialty_id')->nullable()->index()->constrained('specialties')->restrictOnDelete();
            $table->string('scope_code', 64);
            $table->string('status', 16)->default('requested');
            $table->foreignUuid('approved_by')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->timestamp('valid_until')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
        });
        // Empty specialties count as equal, so the general scope is also unique.
        DB::statement("CREATE UNIQUE INDEX professional_scopes_one_open_idx ON professional_scopes (professional_id, (coalesce(cast(specialty_id as text), '')), scope_code) WHERE status IN ('requested', 'approved')");

        Schema::create('professional_affiliations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('professional_id')->index()->constrained('professionals')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->index()->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('facility_id')->nullable()->index()->constrained('healthcare_facilities')->restrictOnDelete();
            $table->foreignUuid('department_id')->nullable()->index()->constrained('departments')->restrictOnDelete();
            $table->string('affiliation_type', 16);
            $table->string('status', 16)->default('requested');
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
        });
        DB::statement("CREATE UNIQUE INDEX professional_affiliations_one_open_idx ON professional_affiliations (professional_id, workspace_id, (coalesce(cast(facility_id as text), ''))) WHERE status <> 'ended'");

        // The logo and cover columns follow when the documents table exists.
        Schema::create('provider_profiles', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->unique()->constrained('workspaces')->restrictOnDelete();
            $table->string('public_name', 150);
            $table->string('slug', 190)->unique();
            $table->text('summary')->nullable();
            $table->string('publication_status', 16)->default('draft');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE professions ADD CONSTRAINT professions_status_check CHECK (status IN ('active', 'inactive'))");
            DB::statement("ALTER TABLE organization_types ADD CONSTRAINT organization_types_status_check CHECK (status IN ('active', 'inactive'))");
            DB::statement("ALTER TABLE professional_scopes ADD CONSTRAINT professional_scopes_status_check CHECK (status IN ('requested', 'approved', 'expired', 'revoked'))");
            DB::statement("ALTER TABLE professional_scopes ADD CONSTRAINT professional_scopes_approval_check CHECK (status <> 'approved' OR approved_by IS NOT NULL)");
            DB::statement("ALTER TABLE professional_affiliations ADD CONSTRAINT professional_affiliations_type_check CHECK (affiliation_type IN ('owner', 'employee', 'visiting'))");
            DB::statement("ALTER TABLE professional_affiliations ADD CONSTRAINT professional_affiliations_status_check CHECK (status IN ('requested', 'active', 'ended'))");
            DB::statement('ALTER TABLE professional_affiliations ADD CONSTRAINT professional_affiliations_dates_check CHECK (ends_on >= starts_on)');
            DB::statement("ALTER TABLE provider_profiles ADD CONSTRAINT provider_profiles_status_check CHECK (publication_status IN ('draft', 'published', 'suspended'))");
        }
    }

    /**
     * @param  list<string>  $values
     */
    private function fill(string $table, array $values): void
    {
        foreach ($values as $value) {
            DB::table($table)->insert(['id' => (string) Str::uuid(), 'code' => Str::upper($value), 'name' => Str::headline($value),
                'slug' => Str::slug(str_replace('_', ' ', $value)), 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        foreach (['provider_profiles', 'professional_affiliations', 'professional_scopes', 'organization_types', 'professions'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
