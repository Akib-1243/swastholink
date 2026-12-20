# SwasthoLink Network — findings log

Append-only record of what was measured while writing the Network specification.
Kept separate from `NETWORK.md` so the spec stays clean and the evidence stays visible.

## 20 December 2026 — first audit

### N-01 is narrower than the spec assumed

The spec said "no screen shows a professional why a credential was rejected, and no
route carries a rejection reason". The second half is **wrong**. Measured:

| Piece           | State                                                                                                                                                         |
| --------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Rejection input | `VerificationController::reject` validates `reasonCode` in `incomplete`, `invalid_document`, `duplicate`, `expired`, `policy_violation` — **required**        |
| Storage         | `verification_requests.reason_code`, plus an encrypted `reviewer_note_encrypted`                                                                              |
| Audit           | `verification.rejected` records the reason code                                                                                                               |
| API response    | `VerificationResource.reasonCode`                                                                                                                             |
| Admin UI        | `professional-review-actions.tsx` → `decision.reject(request.id, reason)`; `verification-request-details.tsx` renders the reason when `status === "rejected"` |

So the operator side is complete. What is missing is the **other end**: the
professional's own credentials screen reads `professional-credentials`
(`CredentialResource`), which returns `status` but **no `reasonCode`**. A professional
therefore sees `rejected` with no explanation, even though the reason is recorded.

**Corrected N-01:** expose the recorded reason to the professional. No new column is
needed — `professional_credentials_id` already links the verification request to the
credential, so the reason can be read from the existing row.

### Credential lifecycle confirmed

`CredentialStatus` has `unverified · pending · verified · rejected · revoked`, and
`canBeSubmitted()` returns true for `unverified` and `rejected` — so a rejected
credential can be corrected and sent again. The provider UI already exposes submit.

### Verification is not a credential endpoint

Verification runs through `Platform/Verification` (`verification-requests` with
`approve` / `reject`), not through `professional-credentials`. There is no
`professional-credentials/{id}/verify` route, and none is needed. The credential's
`status` is changed by the verification decision that references it.

## Open, still unverified

- **N-02** — whether `ProfessionalController::update` returns an approved profile to
  review after its credential-bearing facts change. Not yet read.
- **N-03** — connection-request notifications: the outbox producer set covers
  appointments, prescriptions, reports, consent, payments and refunds; a
  `connection.requested` producer was not observed.
- **N-05** — duplicate detection: no matching module or merge route was seen in
  `HealthcareNetwork`.

### N-02 is not a gap either

The spec claimed "a professional's public profile can be edited after approval without
returning to review". Measured in `UpdateProfessionalProfile::handle()`:

```php
abort_if($professional->wasChanged(['public_name', 'profession_code'])
    && ($professional->publication_status !== ProfessionalStatus::Draft->value
        || $this->verifications->isAwaitingReview('professional', (string) $professional->user_id)),
    409, 'Reviewed details cannot be changed while the profile is published or under review.');
```

A published or under-review professional cannot change the reviewed facts at all — the
server refuses with 409. The intent behind N-02 (a verified badge must not outlive the
facts behind it) is already satisfied. The earlier claim was wrong; no build is needed.

### What was actually built

`apps/provider/src/features/credentials/components/verification-status.tsx`
(`VerificationStatus`, `VerificationHistory`, `reasonLabel`, `reasonRemedy`,
`latestPerCredential`) wired into `practice/credentials`.

It reads `GET /api/v1/verification-requests?subjectType=professional`, which
`VerificationController::index` already scopes to the caller through
`paginateForUser` — so a professional sees only their own requests, using a route
that already existed. **No migration, no new route, no resource change.** The reason
codes the server accepts (`incomplete`, `invalid_document`, `duplicate`, `expired`,
`policy_violation`) each carry a plain-language remedy.

Checks: `pnpm typecheck` clean, `eslint` clean.
