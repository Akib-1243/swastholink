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
        Schema::create('specialties', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('code', 32)->unique();
            $table->string('name', 150);
            $table->string('slug', 150)->unique();
            $table->string('status', 32)->default('active');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
        });

        Schema::create('professional_specialties', function (Blueprint $table): void {
            $table->foreignUuid('professional_id')->constrained('professionals')->cascadeOnDelete();
            $table->foreignUuid('specialty_id')->constrained('specialties')->restrictOnDelete();
            $table->primary(['professional_id', 'specialty_id']);
            $table->index('specialty_id');
        });

        Schema::table('professionals', function (Blueprint $table): void {
            $table->string('slug', 190)->nullable();
            $table->unsignedInteger('version')->default(1);
        });
        Schema::table('professional_credentials', function (Blueprint $table): void {
            $table->date('expires_on')->nullable();
        });
        Schema::table('healthcare_organizations', function (Blueprint $table): void {
            $table->unsignedInteger('version')->default(1);
        });
        Schema::table('healthcare_facilities', function (Blueprint $table): void {
            $table->string('slug', 190)->nullable();
            $table->string('district', 100)->nullable();
            $table->string('address', 300)->nullable();
            $table->unsignedInteger('version')->default(1);
        });

        foreach (['professionals' => 'public_name', 'healthcare_facilities' => 'name'] as $table => $name) {
            foreach (DB::table($table)->select('id', $name)->orderBy('id')->get() as $row) {
                $slug = trim(Str::slug((string) $row->{$name}).'-'.Str::lower(Str::random(8)), '-');
                DB::table($table)->where('id', $row->id)->update(['slug' => $slug]);
            }
        }

        Schema::table('professionals', fn (Blueprint $table) => $table->unique('slug'));
        Schema::table('healthcare_facilities', function (Blueprint $table): void {
            $table->unique(['healthcare_organization_id', 'slug']);
            $table->index('district');
        });

        // Anyone may claim a licence number, but only one claim can be verified.
        DB::statement("CREATE UNIQUE INDEX prof_cred_one_verified_idx ON professional_credentials (lower(issuer), credential_type, lower(identifier)) WHERE status = 'verified'");

        $this->grantCatalogManagement();

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE professionals ALTER COLUMN slug SET NOT NULL');
            DB::statement('ALTER TABLE healthcare_facilities ALTER COLUMN slug SET NOT NULL');
            DB::statement("ALTER TABLE specialties ADD CONSTRAINT specialties_status_check CHECK (status IN ('active', 'inactive'))");
        }
    }

    /** Existing installations already have their roles; new ones get them from RoleSeeder. */
    private function grantCatalogManagement(): void
    {
        $role = DB::table('roles')->where('code', 'platform_admin')->value('id');
        if ($role === null || DB::table('capabilities')->where('code', 'catalog.manage')->exists()) {
            return;
        }
        $times = ['created_at' => now(), 'updated_at' => now()];
        $capability = (string) Str::uuid();
        DB::table('capabilities')->insert(['id' => $capability, 'code' => 'catalog.manage',
            'description' => 'Maintain shared reference lists such as specialties', ...$times]);
        DB::table('role_capabilities')->insert(['role_id' => $role, 'capability_id' => $capability, ...$times]);
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS prof_cred_one_verified_idx');
        Schema::table('healthcare_facilities', function (Blueprint $table): void {
            $table->dropUnique(['healthcare_organization_id', 'slug']);
            $table->dropIndex(['district']);
        });
        Schema::table('healthcare_facilities', fn (Blueprint $table) => $table->dropColumn(['slug', 'district', 'address', 'version']));
        Schema::table('healthcare_organizations', fn (Blueprint $table) => $table->dropColumn('version'));
        Schema::table('professional_credentials', fn (Blueprint $table) => $table->dropColumn('expires_on'));
        Schema::table('professionals', fn (Blueprint $table) => $table->dropUnique(['slug']));
        Schema::table('professionals', fn (Blueprint $table) => $table->dropColumn(['slug', 'version']));
        Schema::dropIfExists('professional_specialties');
        Schema::dropIfExists('specialties');
        DB::table('capabilities')->where('code', 'catalog.manage')->delete();
    }
};
