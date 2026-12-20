<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Listings\Controllers;

use App\Modules\Diagnostics\TestCatalog\Models\TestOffering;
use App\Modules\HealthcareAccess\HealthcarePackages\Models\HealthcarePackage;
use App\Modules\HealthcareAccess\Offerings\Models\ServiceOffering;
use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Shared\Http\Page;
use App\Shared\Support\SearchTerm;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Platform reviewers take one provider listing (a lab test offering, a service offering
 * or a package) off the public site, or put it back. The owner's own publication status
 * is left alone, so publishing again does not lift a suspension.
 */
final class ListingModerationController
{
    /** Route kind → model, suspend action, restore action and audit target type. */
    private const array KINDS = [
        'test_offering' => [TestOffering::class, AuditAction::TestOfferingSuspend->value, AuditAction::TestOfferingRestore->value, 'test_offering'],
        'service_offering' => [ServiceOffering::class, AuditAction::ServiceOfferingSuspend->value, AuditAction::ServiceOfferingRestore->value, 'service_offering'],
        'package' => [HealthcarePackage::class, AuditAction::PackageSuspend->value, AuditAction::PackageRestore->value, 'healthcare_package'],
    ];

    public function __construct(private CapabilityResolver $capabilities, private AuditService $audit) {}

    /**
     * Reviewer list of one kind of listing across every provider, newest first,
     * with the version the suspend and restore actions need.
     */
    public function index(Request $request): JsonResponse
    {
        abort_unless($this->capabilities->hasPlatformCapability($request->user(), 'verification.review'), 403);
        $filters = $request->validate([
            'kind' => ['required', Rule::in(array_keys(self::KINDS))],
            'suspended' => ['sometimes', 'in:true,false,1,0'],
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);
        $kind = $filters['kind'];
        $search = trim((string) ($filters['search'] ?? ''));
        $query = match ($kind) {
            'test_offering' => TestOffering::query()->with(['test:id,name', 'workspace:id,name'])
                ->when($search !== '', fn ($q) => $q->whereHas('test', fn ($t) => SearchTerm::apply($t, ['name'], $search))),
            'service_offering' => ServiceOffering::query()->with(['service:id,name', 'workspace:id,name'])
                ->when($search !== '', fn ($q) => $q->whereHas('service', fn ($t) => SearchTerm::apply($t, ['name'], $search))),
            default => HealthcarePackage::query()->with('workspace:id,name')
                ->when($search !== '', fn ($q) => SearchTerm::apply($q, ['name'], $search)),
        };
        if ($request->has('suspended')) {
            $request->boolean('suspended') ? $query->whereNotNull('platform_suspended_at') : $query->whereNull('platform_suspended_at');
        }
        $page = $query->latest('updated_at')->orderBy('id')->paginate(Page::size($request));

        return response()->json([
            'data' => collect($page->items())->map(fn (Model $listing): array => [
                'id' => (string) $listing->getKey(),
                'kind' => $kind,
                'name' => match ($kind) {
                    'test_offering' => $listing->test?->name,
                    'service_offering' => $listing->service?->name,
                    default => $listing->getAttribute('name'),
                },
                'provider' => $listing->workspace?->name,
                'workspaceId' => (string) $listing->getAttribute('workspace_id'),
                'publicationStatus' => $listing->getAttribute('publication_status'),
                'platformSuspended' => $listing->getAttribute('platform_suspended_at') !== null,
                'platformSuspensionReason' => $listing->getAttribute('platform_suspension_reason'),
                'version' => (int) $listing->getAttribute('version'),
            ])->all(),
            'meta' => ['page' => $page->currentPage(), 'perPage' => $page->perPage(), 'total' => $page->total()],
        ]);
    }

    public function suspend(Request $request, string $id): JsonResponse
    {
        return $this->change($request, $id, true);
    }

    public function restore(Request $request, string $id): JsonResponse
    {
        return $this->change($request, $id, false);
    }

    private function change(Request $request, string $id, bool $suspending): JsonResponse
    {
        abort_unless($this->capabilities->hasPlatformCapability($request->user(), 'verification.review'), 403);
        $data = $request->validate([
            'version' => ['required', 'integer', 'min:1'],
            'reasonCode' => ['required', Rule::in(AuditService::GOVERNANCE)],
        ]);
        [$model, $suspendAction, $restoreAction, $target] = self::KINDS[(string) $request->route()?->defaults['kind']];

        /** @var TestOffering|ServiceOffering|HealthcarePackage $listing */
        $listing = $model::query()->lockForUpdate()->findOrFail($id);
        $suspended = $listing->getAttribute('platform_suspended_at') !== null;
        abort_if($suspending === $suspended, 409, $suspending ? 'This listing is already suspended.' : 'This listing is not suspended.');
        $listing->changeAtVersion($data['version'], $suspending
            ? ['platform_suspended_at' => now(), 'platform_suspension_reason' => $data['reasonCode']]
            : ['platform_suspended_at' => null, 'platform_suspension_reason' => null]);
        $this->audit->record($request, $suspending ? $suspendAction : $restoreAction, $target, $id,
            workspaceId: (string) $listing->getAttribute('workspace_id'), reasonCode: $data['reasonCode']);

        return response()->json([
            'id' => $id,
            'platformSuspended' => $suspending,
            'platformSuspensionReason' => $suspending ? $data['reasonCode'] : null,
            'version' => (int) $listing->getAttribute('version'),
        ]);
    }
}
