<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Media\Controllers;

use App\Integrations\Storage\DocumentStorage;
use App\Modules\ContentManagement\Media\Actions\UploadMediaDocument;
use App\Modules\ContentManagement\Media\Models\MediaAsset;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Policies\ProviderProfilePolicy;
use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\SharedServices\DocumentManagement\Enums\DocumentScanStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\File;
use RuntimeException;

/**
 * Publishes a provider's own pictures and serves the published ones to everyone.
 *
 * A picture is uploaded through the normal document pipeline, so it is scanned
 * before it can be turned into a media asset. Only a document that passed its
 * safety check, belongs to the acting professional's workspace, and is an image
 * may become an asset. Serving reads the bytes back through the same verified
 * path, so a published picture is still integrity-checked on the way out.
 */
final class MediaAssetController
{
    public function __construct(
        private AuditService $audit,
        private ProviderAccess $providers,
        private DocumentStorage $storage,
        private ProviderProfilePolicy $profiles,
        private CapabilityResolver $capabilities,
    ) {}

    /** The acting workspace's own assets, newest first. */
    public function index(Request $request): JsonResponse
    {
        $workspaceId = $this->actingWorkspace($request);

        $assets = MediaAsset::query()
            ->join('documents', 'documents.id', '=', 'media_assets.document_id')
            ->where('documents.workspace_id', $workspaceId)
            ->orderByDesc('media_assets.created_at')
            ->select('media_assets.*', 'documents.content_type', 'documents.size_bytes')
            ->paginate(20);

        return response()->json([
            'data' => collect($assets->items())->map(fn ($asset): array => $this->present($asset))->all(),
            'meta' => ['page' => $assets->currentPage(), 'perPage' => $assets->perPage(), 'total' => $assets->total()],
        ]);
    }

    /** Uploads a picture for the acting workspace and returns its document id. */
    public function upload(Request $request, UploadMediaDocument $upload): JsonResponse
    {
        $workspaceId = $this->actingWorkspace($request);
        $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'file' => ['required', File::types(['png', 'jpg', 'jpeg'])->max(DocumentStorage::MAX_BYTES / 1024)],
        ]);

        $document = $upload->handle($request, $workspaceId);

        return response()->json([
            'id' => $document->id,
            'contentType' => $document->content_type,
            'scanStatus' => $document->scan_status,
        ], 201);
    }

    /** Turns an already-uploaded, already-scanned image into a media asset. */
    public function store(Request $request): JsonResponse
    {
        $workspaceId = $this->actingWorkspace($request);
        $data = $request->validate([
            'documentId' => ['required', 'uuid'],
            'altText' => ['required', 'string', 'max:300'],
            'credit' => ['sometimes', 'nullable', 'string', 'max:200'],
            'purpose' => ['required', 'in:'.implode(',', MediaAsset::PURPOSES)],
            'widthPx' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:20000'],
            'heightPx' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:20000'],
        ]);

        $document = DB::table('documents')->where('id', $data['documentId'])
            ->where('workspace_id', $workspaceId)->firstOrFail();

        abort_unless($document->scan_status === DocumentScanStatus::Clean->value, 409, 'The picture has not passed its safety check.');
        abort_unless(in_array($document->content_type, ['image/png', 'image/jpeg'], true), 422, 'Only PNG and JPEG pictures can be published.');
        abort_if(MediaAsset::query()->where('document_id', $document->id)->exists(), 409, 'This picture is already a media asset.');

        $asset = DB::transaction(function () use ($data, $document, $request): MediaAsset {
            // The model mints its own uuid, so the id is read back from the row
            // rather than guessed here; returning a made-up id would break the
            // client's next call and point the audit event at nothing.
            $asset = MediaAsset::query()->create([
                'document_id' => $document->id,
                'alt_text' => $data['altText'],
                'credit' => $data['credit'] ?? null,
                'publication_status' => 'draft',
                'purpose' => $data['purpose'],
                'width_px' => $data['widthPx'] ?? null,
                'height_px' => $data['heightPx'] ?? null,
            ]);
            $this->audit->record($request, 'media_asset.create', 'media_asset', $asset->id, workspaceId: $document->workspace_id);

            return $asset;
        });

        return response()->json(['id' => $asset->id, 'status' => 'draft'], 201);
    }

    /** Publishes an asset so the public directory may show it. */
    public function publish(Request $request, string $id): JsonResponse
    {
        $workspaceId = $this->actingWorkspace($request);
        $asset = MediaAsset::query()->join('documents', 'documents.id', '=', 'media_assets.document_id')
            ->where('media_assets.id', $id)->where('documents.workspace_id', $workspaceId)
            ->select('media_assets.*', 'documents.scan_status', 'documents.workspace_id')->firstOrFail();

        abort_unless($asset->scan_status === DocumentScanStatus::Clean->value, 409, 'The picture has not passed its safety check.');
        abort_if($asset->publication_status === 'published', 409, 'This picture is already published.');

        DB::transaction(function () use ($asset, $request): void {
            MediaAsset::query()->whereKey($asset->id)->update([
                'publication_status' => 'published',
                'updated_at' => now(),
                'version' => DB::raw('version + 1'),
            ]);
            $this->audit->record($request, 'media_asset.publish', 'media_asset', $asset->id, workspaceId: $asset->workspace_id);
        });

        return response()->json(['id' => $asset->id, 'status' => 'published']);
    }

    /** One of the acting workspace's own assets, as data; the picture itself is served by show(). */
    public function detail(Request $request, string $id): JsonResponse
    {
        $workspaceId = $this->actingWorkspace($request);
        $asset = MediaAsset::query()
            ->join('documents', 'documents.id', '=', 'media_assets.document_id')
            ->where('media_assets.id', $id)->where('documents.workspace_id', $workspaceId)
            ->select('media_assets.*', 'documents.content_type', 'documents.size_bytes')
            ->firstOrFail();

        return response()->json($this->present($asset));
    }

    /** Withdraws a picture from the public directory. */
    public function archive(Request $request, string $id): JsonResponse
    {
        $workspaceId = $this->actingWorkspace($request);
        $asset = MediaAsset::query()->join('documents', 'documents.id', '=', 'media_assets.document_id')
            ->where('media_assets.id', $id)->where('documents.workspace_id', $workspaceId)
            ->select('media_assets.*', 'documents.workspace_id')->firstOrFail();

        DB::transaction(function () use ($asset, $request): void {
            MediaAsset::query()->whereKey($asset->id)->update([
                'publication_status' => 'archived',
                'updated_at' => now(),
                'version' => DB::raw('version + 1'),
            ]);
            $this->audit->record($request, 'media_asset.archive', 'media_asset', $asset->id, workspaceId: $asset->workspace_id);
        });

        return response()->json(['id' => $asset->id, 'status' => 'archived']);
    }

    /**
     * Shows an asset as a professional's photo, or an organization's logo or cover.
     *
     * The asset must belong to the acting workspace and have the matching purpose.
     * A photo is only ever set on the signed-in user's own professional profile; a
     * logo or cover only on the organization behind this workspace, and only by
     * someone allowed to edit that organization's profile. The public directory
     * still shows nothing until the asset itself is published.
     */
    public function attach(Request $request, string $id): JsonResponse
    {
        $workspaceId = $this->actingWorkspace($request);
        $target = $request->validate(['target' => ['required', 'in:professional_photo,organization_logo,organization_cover']])['target'];

        $asset = MediaAsset::query()->join('documents', 'documents.id', '=', 'media_assets.document_id')
            ->where('media_assets.id', $id)->where('documents.workspace_id', $workspaceId)
            ->select('media_assets.*')->firstOrFail();

        $purpose = ['professional_photo' => 'photo', 'organization_logo' => 'logo', 'organization_cover' => 'cover'][$target];
        abort_unless($asset->purpose === $purpose, 422, "Only a picture made for a {$purpose} can be used here.");
        abort_if($asset->publication_status === 'archived', 409, 'This picture has been withdrawn.');

        DB::transaction(function () use ($request, $asset, $target, $workspaceId): void {
            if ($target === 'professional_photo') {
                $professional = $this->providers->professional($request->user());
                abort_if($professional === null, 403);
                DB::table('professionals')->where('id', $professional->id)->update([
                    'photo_media_id' => $asset->id, 'updated_at' => now(), 'version' => DB::raw('version + 1'),
                ]);
            } else {
                $organizationId = DB::table('workspaces')->where('id', $workspaceId)->value('organization_id');
                $organization = HealthcareOrganization::query()->where('organization_id', $organizationId)->first();
                abort_unless($organization !== null && $this->profiles->update($request->user(), $organization), 403);
                $column = $target === 'organization_logo' ? 'logo_media_id' : 'cover_media_id';
                DB::table('healthcare_organizations')->where('id', $organization->id)->update([
                    $column => $asset->id, 'updated_at' => now(), 'version' => DB::raw('version + 1'),
                ]);
            }
            $this->audit->record($request, 'media_asset.attach', 'media_asset', $asset->id, workspaceId: $workspaceId);
        });

        return response()->json(['id' => $asset->id, 'target' => $target]);
    }

    /**
     * The bytes of a published picture. Public, so no sign-in and no audit write.
     *
     * The asset version is part of the URL, so a picture that changes gets a new
     * address rather than a stale cached copy. Caching itself is left to the
     * application's security headers, which mark every response no-store; that is
     * a deliberate posture and is not relaxed for pictures.
     */
    public function show(string $id): Response
    {
        $asset = MediaAsset::query()
            ->join('documents', 'documents.id', '=', 'media_assets.document_id')
            ->where('media_assets.id', $id)
            ->where('media_assets.publication_status', 'published')
            ->select('media_assets.id', 'media_assets.document_id', 'media_assets.version as asset_version',
                'documents.content_type', 'documents.scan_status')
            ->firstOrFail();

        abort_unless($asset->scan_status === DocumentScanStatus::Clean->value, 409, 'The picture has not passed its safety check.');

        try {
            $bytes = $this->storage->read($asset->document_id);
        } catch (RuntimeException) {
            abort(503, 'Private storage is temporarily unavailable.');
        }

        return response($bytes, 200, [
            'Content-Type' => $asset->content_type,
            'Content-Length' => (string) strlen($bytes),
            // Pictures are rendered, never executed, so this is the safe posture for them.
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function present(object $asset): array
    {
        return [
            'id' => $asset->id,
            'purpose' => $asset->purpose,
            'status' => $asset->publication_status,
            'altText' => $asset->alt_text,
            'credit' => $asset->credit,
            'widthPx' => $asset->width_px,
            'heightPx' => $asset->height_px,
            'contentType' => $asset->content_type,
            'sizeBytes' => $asset->size_bytes,
            'version' => $asset->version,
            // The public URL only resolves once the asset is published.
            'url' => $asset->publication_status === 'published'
                ? '/api/v1/media/'.$asset->id.'?v='.$asset->version
                : null,
        ];
    }

    /**
     * The one workspace this request may act in.
     *
     * The workspace is named explicitly and checked against what the user may do
     * there: a provider manages their own pictures, and an organization manager
     * manages the organization's, even when they are not a professional.
     */
    private function actingWorkspace(Request $request): string
    {
        $workspaceId = $request->validate(['workspaceId' => 'required|uuid'])['workspaceId'];
        $allowed = collect($this->capabilities->forUser($request->user()))->contains(
            fn (array $capability): bool => in_array($capability['code'], ['provider.enter', 'organization.manage'], true)
                && ($capability['workspaceId'] ?? null) === $workspaceId,
        );
        abort_unless($allowed, 403);

        return $workspaceId;
    }
}
