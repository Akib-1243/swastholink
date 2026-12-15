<?php

declare(strict_types=1);

namespace Tests\Feature\Professional;

use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Database\Seeders\ReferenceDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class SpecialtyListTest extends TestCase
{
    use RefreshDatabase;

    private const PATH = '/api/v1/specialties';

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->roles()->attach(Role::query()->where('code', 'platform_admin')->firstOrFail());
    }

    public function test_an_administrator_maintains_the_list(): void
    {
        $this->signIn($this->admin);
        $id = $this->postJson(self::PATH, ['code' => 'cardio', 'name' => 'Heart Care'])->assertCreated()
            ->assertJson(['code' => 'CARDIO', 'slug' => 'heart-care', 'status' => 'active', 'version' => 1])->json('id');
        $this->postJson(self::PATH, ['code' => 'CARDIO', 'name' => 'Other'])->assertUnprocessable()->assertJsonValidationErrors('code');

        $this->patchJson(self::PATH."/{$id}", ['name' => 'Cardiology', 'version' => 1])->assertOk()
            ->assertJson(['name' => 'Cardiology', 'code' => 'CARDIO', 'version' => 2]);
        $this->patchJson(self::PATH."/{$id}", ['name' => 'Stale edit', 'version' => 1])->assertConflict();
        $this->patchJson(self::PATH."/{$id}", ['name' => 'No version'])->assertUnprocessable();

        $this->assertSame('Cardiology', Specialty::query()->sole()->name);
        $this->assertDatabaseCount('audit_events', 2);
    }

    public function test_other_people_read_only_active_specialties(): void
    {
        $active = Specialty::query()->create(['code' => 'ENT', 'name' => 'ENT', 'slug' => 'ent']);
        $retired = Specialty::query()->create(['code' => 'OLD', 'name' => 'Old', 'slug' => 'old', 'status' => 'inactive']);

        $this->getJson(self::PATH)->assertUnauthorized();
        $this->signIn(User::factory()->create());
        $this->getJson(self::PATH.'?status=inactive')->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $active->id);
        $this->getJson(self::PATH."/{$retired->id}")->assertNotFound();
        $this->getJson(self::PATH.'/not-a-uuid')->assertNotFound();
        $this->postJson(self::PATH, ['code' => 'NEW', 'name' => 'New'])->assertForbidden();
        $this->patchJson(self::PATH."/{$active->id}", ['name' => 'Mine', 'version' => 1])->assertForbidden();

        $this->signIn($this->admin);
        $this->getJson(self::PATH.'?status=inactive')->assertOk()->assertJsonPath('data.0.id', $retired->id);
    }

    public function test_lists_return_at_most_fifty_rows_and_seeding_twice_changes_nothing(): void
    {
        $this->seed(ReferenceDataSeeder::class);
        $count = Specialty::query()->count();
        Specialty::query()->where('code', 'ENT')->update(['name' => 'Edited']);
        $this->seed(ReferenceDataSeeder::class);

        $this->assertSame($count, Specialty::query()->count());
        $this->assertSame('Edited', Specialty::query()->where('code', 'ENT')->sole()->name);
        $this->signIn($this->admin);
        $this->getJson(self::PATH.'?perPage=500&page=2')->assertOk()->assertJsonPath('meta', ['page' => 2, 'perPage' => 50, 'total' => $count]);
    }

    private function signIn(User $user): void
    {
        $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => now()->timestamp]);
    }
}
