<?php

declare(strict_types=1);

namespace App\Shared\Records;

use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;

/**
 * Who may read and change the records of one module.
 *
 * A record belongs to a workspace, either directly through `workspace_id` or
 * through the rows it points to (PATH). The same rule answers reads, changes
 * and the check after a record is created, so the three cannot drift apart.
 *
 * ACCESS says whose workspaces count:
 * - `workspace`: managers (`workspace.manage`) change, readers (`workspace.read`) read;
 * - `clinical`: also the verified professionals of the workspace, as in HealthcareOperations;
 * - `platform`: records of no workspace, kept by holders of PLATFORM_CAPABILITY.
 *
 * A PATH that ends at `organizations` gives the record to every workspace of that organization.
 *
 * @template TModel of Model
 */
abstract class RecordPolicy
{
    protected const string ACCESS = 'workspace';

    /**
     * How a row reaches its workspace: [column, parent table] pairs. Empty when
     * the table has `workspace_id` itself.
     *
     * @var list<array{0: string, 1: string}>
     */
    protected const array PATH = [];

    protected const string PLATFORM_CAPABILITY = 'catalog.manage';

    public function __construct(
        protected CapabilityResolver $capabilities,
        protected ProviderAccess $providers,
    ) {}

    /**
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public function readable(Builder $query, User $actor): Builder
    {
        return $this->within($query, $actor, false);
    }

    /**
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public function manageable(Builder $query, User $actor): Builder
    {
        return $this->within($query, $actor, true);
    }

    /** The actor may change this record. */
    public function mayManage(User $actor, Model $record): bool
    {
        return $this->manageable($record->newQuery()->whereKey($record->getKey()), $actor)->exists();
    }

    /** The actor may create records somewhere: a list of nothing still lets them read. */
    public function mayCreate(User $actor): bool
    {
        return static::ACCESS === 'platform'
            ? $this->capabilities->hasPlatformCapability($actor, static::PLATFORM_CAPABILITY)
            : $this->workspaceIds($actor, true) !== [];
    }

    /**
     * Refuses a reference to a row of another workspace. A form must not be able
     * to attach, say, another hospital's warehouse.
     *
     * @param  array<string, mixed>  $attributes
     * @param  array<string, string>  $references  column => table that has workspace_id
     */
    public function assertReferences(User $actor, array $attributes, array $references): void
    {
        if ($references === [] || static::ACCESS === 'platform') {
            return;
        }
        $ids = $this->workspaceIds($actor, false);
        foreach ($references as $column => $table) {
            $value = $attributes[$column] ?? null;
            if ($value === null) {
                continue;
            }
            $visible = DB::table($table)->where('id', $value)->whereIn('workspace_id', $ids)->exists();
            abort_unless($visible, 422, "The {$column} given is not one you may use.");
        }
    }

    /**
     * The workspaces whose records the actor may read, or change.
     *
     * @return list<string>
     */
    public function workspaceIds(User $actor, bool $manage): array
    {
        $ids = $this->capabilities->workspaceIdsWith($actor, 'workspace.manage');
        if (! $manage) {
            array_push($ids, ...$this->capabilities->workspaceIdsWith($actor, 'workspace.read'));
        }
        if (static::ACCESS === 'clinical') {
            array_push($ids, ...$this->providers->workspaceIds($actor));
        }

        return array_values(array_unique($ids));
    }

    /**
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    private function within(Builder $query, User $actor, bool $manage): Builder
    {
        if (static::ACCESS === 'platform') {
            return $this->capabilities->hasPlatformCapability($actor, static::PLATFORM_CAPABILITY)
                ? $query : $query->whereRaw('1 = 0');
        }
        $ids = $this->workspaceIds($actor, $manage);
        $table = $query->getModel()->getTable();
        if (static::PATH === []) {
            return $query->whereIn("{$table}.workspace_id", $ids);
        }
        [$column, $parent] = static::PATH[0];

        return $query->whereIn("{$table}.{$column}", $this->chain($parent, array_slice(static::PATH, 1), $ids));
    }

    /**
     * @param  list<array{0: string, 1: string}>  $rest
     * @param  list<string>  $ids
     */
    private function chain(string $table, array $rest, array $ids): QueryBuilder
    {
        $query = DB::table($table)->select("{$table}.id");
        if ($rest === []) {
            return $table === 'organizations'
                ? $query->whereIn('organizations.id', DB::table('workspaces')->select('organization_id')->whereIn('id', $ids))
                : $query->whereIn("{$table}.workspace_id", $ids);
        }
        [$column, $parent] = $rest[0];

        return $query->whereIn("{$table}.{$column}", $this->chain($parent, array_slice($rest, 1), $ids));
    }
}
