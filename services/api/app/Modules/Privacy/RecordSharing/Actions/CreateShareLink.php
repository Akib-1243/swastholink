<?php

declare(strict_types=1);

namespace App\Modules\Privacy\RecordSharing\Actions;

use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use App\Modules\Privacy\RecordSharing\Models\ShareLink;
use App\Modules\Privacy\RecordSharing\Requests\StoreShareLinkRequest;
use App\Shared\Http\Timestamp;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * A share never gives more than its consent: not other records, not a longer time, not another reader.
 * Call inside a transaction.
 */
final class CreateShareLink
{
    public function __construct(private ConsentEvaluationService $consents) {}

    /**
     * @return array{ShareLink, string} The token is returned only here.
     */
    public function handle(StoreShareLinkRequest $request): array
    {
        $actor = $request->actor();
        $consent = Consent::query()->unexpired()->whereKey($request->validated('consentId'))
            ->whereHas('patient', fn ($q) => $q->where('user_id', $actor->id))->first()
            ?? throw ValidationException::withMessages(['consentId' => ['Choose one of your active consents.']]);

        $expiresAt = Timestamp::from($request, 'expiresAt') ?? now();
        if ($expiresAt->gt($consent->valid_until)) {
            throw ValidationException::withMessages(['expiresAt' => ['A share cannot last longer than its consent.']]);
        }

        /** @var list<string> $wanted */
        $wanted = $request->validated('recordIds');
        $recordIds = $this->consents->coveredBy($consent)->current()->whereIn('patient_records.id', $wanted)->pluck('id');
        if ($recordIds->count() !== count($wanted)) {
            throw ValidationException::withMessages(['recordIds' => ['Every record must be one that this consent lets the provider read.']]);
        }

        $token = Str::random(64);
        $share = ShareLink::query()->create(['consent_id' => $consent->id, 'created_by' => $actor->id, 'token_hash' => ShareLink::digest($token), 'expires_at' => $expiresAt]);
        $share->records()->createMany($recordIds->map(fn (string $id): array => ['record_id' => $id])->all());

        return [$share, $token];
    }
}
