# SwasthoLink Provider

**Status:** specification v1 · 20 December 2026 · supersedes the 19-line stub.
**Method:** 199 provider pages, the access gate, and the signing action read from source this session.

Provider is the professional's working app: the care team opens an encounter, documents it,
signs it, orders from it, and hands the patient over. Its acceptance is three clauses, and
they are unusually well chosen because each guards a different failure:

> **Acceptance, verbatim:** *"Deny outside care relationship or scope; preserve signed
> history; validate handovers."*

**Deny** protects the patient from the wrong clinician. **Preserve** protects the record from
being quietly rewritten. **Validate** protects the next team from inheriting a lie.

## 1. Actors

| Actor | May | May never |
|---|---|---|
| Clinician in a consented workspace | open an encounter, document, order, sign, amend, discharge | act in a workspace they are not a member of; sign without consent |
| Consented professional | read what the consent covers | write outside its scope |
| Care team | assign members, validate a handover | edit a signed version in place |
| Facility operator | manage wards, beds, transfers, discharge summaries | sign a clinical record |

## 2. The access gate is real and lives in one place

```ts
// apps/provider/src/lib/access.ts
export async function canAccessWorkspace(workspaceId: string, capability: string) {
  return can(await getSession(), workspaceId, capability)
}
```

`apps/provider/src/lib/access.ts` and `lib/auth/require-auth.ts` both carry
`import "server-only"`, so the gate cannot be shipped to the browser and bypassed. That is
the correct shape: authorisation resolved on the server, per workspace, per capability —
not a client-side menu. 199 pages sit behind it.

## 3. Signing: the most carefully built thing in the system

`SignClinicalRecord` is the strongest piece of enforcement read this session. Its own
docblock states the contract, and the code matches it:

```php
abort_unless($this->consents->mayWrite($signer, $record->patient_id, $record->workspace_id,
             $record->record_kind, $record->id), 403, 'The patient has not allowed this.');

$record = PatientRecord::query()->whereKey($record->id)->lockForUpdate()->sole();  // lock, then read

$existing = …where('record_version', $expectedVersion)->first();
if ($existing !== null) { return $existing; }            // same request again → same answer

abort_if($record->status === ClinicalRecordStatus::EnteredInError, 409, 'A record entered in error cannot be signed.');
abort_unless($record->has_content, 409, 'Only a record with content can be signed.');
abort_unless($record->version === $expectedVersion, 409, 'This record was changed by someone else. Reload it and try again.');
```

Four properties, each of which most systems get wrong:

| Property | How it is achieved |
|---|---|
| **Consent-gated** | signing requires `mayWrite`, not merely membership |
| **Locked before read** | `lockForUpdate()` before the version is read, so the hash covers exactly that version |
| **Idempotent** | re-signing the same version returns the existing signature with 200, not a second row |
| **Tamper-evident** | a SHA-256 `content_hash` is stored with the signature |
| **Version-moving** | the record moves to its next version, so a stale holder is told to reload |

`ClinicalRecordSigned` is dispatched and a listener writes a durable
`clinical.record.sign` audit event, so the signature exists twice — in the row and in the
audit trail. Later changes must go through an amendment, which keeps what was signed before.

## 4. Measured gaps

| # | Gap | Severity |
|---|---|---|
| **P-01** | **Signing is reachable from exactly one screen, and it is not the clinical spine.** `/patient-records/{id}/sign` is served and the action is bullet-proof, but the only UI that calls it is `features/workspace/components/records.tsx` — a generic records table. The encounter chart (`encounter-chart.tsx`), which is where a clinician actually documents, has no sign control at all. So the safest action in the codebase is the hardest one to reach. | **S1** |
| **P-02** | **Signed history is never shown.** A signature carries signer, time, `record_version` and `content_hash`, and nothing renders it. A clinician cannot see that a record was signed, by whom, when, or that the current version differs from the signed one. *"Preserve signed history"* is satisfied in the database and invisible in the product. | **S1** |
| P-03 | **Discharge approval has no control.** `POST /discharge-management/{id}/approve` is served; `discharge-view.tsx` offers a status filter of `draft · pending · approved · discharged · cancelled` and no action, so a summary can never be approved and `approved` is a state the screen advertises but cannot reach. | **S2** |
| P-04 | **Handover validation is unverified.** `response/handovers` exists as a screen and discharge summaries exist as records; whether a handover is rejected when its content is incomplete is untested. | S2 |
| P-05 | **Care-relationship denial has no negative test.** The gate exists (`can()` per workspace), but nothing proves a clinician outside the care relationship is refused rather than shown an empty list. | S2 |

## 5. Acceptance for this product

1. A clinician documents in the encounter chart and signs the record **from that chart**.
2. Signing without consent returns 403 with a plain reason; signing a stale version returns
   409 telling the signer to reload; signing an empty draft is refused.
3. A signed record shows: who signed, when, which version, and whether the current version
   is still the signed one.
4. Amending a signed record keeps the prior signature and its hash.
5. A discharge summary can be approved by someone holding the capability, and the reason
   trail survives.
6. Negative: a clinician outside the workspace sees the refusal, not an empty screen.

## 6. Build order

| Step | Work | Closes |
|---|---|---|
| 1 | **Signature panel** on the encounter chart: sign, and show the signed history | P-01, P-02 |
| 2 | Discharge summary approval action | P-03 |
| 3 | Handover validation on incomplete content | P-04 |
| 4 | A negative test for the access gate | P-05 |

## 7. Decisions the owner must make

| ID | Decision | Blocks |
|---|---|---|
| P-D1 | May a record be signed without content check against a template, or is `has_content` sufficient? | step 1 |
| P-D2 | When a signed record is amended, must the amendment itself be signed? | step 1 wording |
| P-D3 | Who may approve a discharge summary — any clinician on the team, or a named responsible one? | step 2 |
| P-D4 | Does a discharge summary require a minimum content set before approval? | P-04 |

Recommended defaults: **P-D1** `has_content` is sufficient — a mandatory template turns
documentation into a form. **P-D2** yes; an unsigned amendment is the exact hole signing
exists to close. **P-D3** any team member holding the capability, recorded. **P-D4** yes,
for a discharge summary specifically, because it is the artefact the next team receives.
