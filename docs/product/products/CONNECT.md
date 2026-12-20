# SwasthoLink Connect

**Status:** specification v1 · 20 December 2026 · supersedes the 17-line stub.
**Method:** 42 interoperability routes, the connector config and every tracked screen read from source this session.

Connect is the layer where the platform talks to systems it does not control. Everything
here is judged by two questions: **did the right record arrive**, and **can we prove what
we sent** when someone disputes it. The product doc names exactly that:

> **Acceptance, verbatim:** *"No automatic patient merge; replay-safe processing; preserve
> original source and mapping evidence."*

Three promises, each guarding a different catastrophe: **no silent merge** (two patients
become one), **no double processing** (a retried message writes twice), **no lost evidence**
(a partner claims we sent something else).

## 1. Actors

| Actor | May | May never |
|---|---|---|
| Partner system operator | register a system, request a connection, submit inbound messages | enable a connection without approval; merge patients |
| Integration reviewer | activate or revoke a connection, review a match candidate, resolve a reconciliation | edit an inbound payload |
| Platform operator | see connector status, retry a failed submission | force a merge; alter a stored original |
| Clinician | trigger a submission for their own patient | read another workspace's exchange log |

## 2. What is served: 42 routes

| Group | Prefix | Routes |
|---|---|---|
| External systems | `interoperability/external-systems` | index, show, store, update, **disable** |
| System connections | `interoperability/system-connections` | index, show, store, **activate, revoke** |
| Exchanges | `interoperability/exchanges` | index, show, **retry** |
| Transformations | `interoperability/transformations/{id}` | show |
| Synchronisations | `interoperability/synchronizations` | index, show, **retry** |
| External organisations | `interoperability/external-organizations` | index, show, store, update |
| Integration gateway | `interoperability/integration-gateway` | index, show, store |
| Patient matching | `interoperability/patient-matching` | index, show, **storeCandidate, review** |
| Reconciliation | `interoperability/reconciliation` | index, show, **resolve** |
| External identifiers | `interoperability/external-identifiers` | index, show, store |
| Inbound messages | `interoperability/inbound-messages` | index, show, **replay** |
| **Shared Health Record (SHR)** | `interoperability/shr` | **status**, submissions, submission, **store, retry** |

The lifecycle verbs are the right ones: a connection is *activated* and *revoked* rather
than deleted, an exchange is *retried*, a match is *reviewed* by a human, a reconciliation
is *resolved*, and an inbound message is *replayed* rather than re-sent.

## 3. The national connector is built, correct, and deliberately off

`config/interoperability.php`:

```php
'enabled' => false,
'shr' => [
    'enabled'  => env('SHR_CONNECTOR_ENABLED', false),
    'endpoint' => env('SHR_CONNECTOR_ENDPOINT'),
    'ig_version' => env('BD_FHIR_IG_VERSION', '0.2.0'),
    'timeout'  => (int) env('SHR_CONNECTOR_TIMEOUT', 15),
],
```

Its own docblock states the position precisely: *"Outbound Shared Health Record connector
(gap G-20). Stays off until DGHS approves an endpoint and onboarding (R-02, R-08). The
mapping is built and tested; nothing is sent while `enabled` is false or the endpoint is
empty, and the connector answers 503."*

That is the correct engineering answer to a national integration that has no approved
endpoint: build the mapping, prove it, and gate the send behind a switch that fails closed
with a truthful status code. Eight source files back it — controller, status enum, model,
policy, query, resource, `ShrBundleMapper`, `ShrConnector` — and the FHIR target is
`bd.fhir.core 0.2.0`, the Bangladesh Core IG in Trial Use.

The api-client is complete too:

```ts
// packages/api-client/src/endpoints/interoperability/shr.ts
status()                      // ShrConnectorStatus
submissions.list(params)      // OffsetPage<ShrSubmission>, filterable by patient, workspace, status
submissions.getById(id)
submissions.create({ workspaceId, patientId })   // 503 while disabled
submissions.retry(id)         // works while status is "failed"
```

## 4. Measured gap: the operator cannot see any of it

The admin app has **12 interoperability views** — connections, dicom, failed jobs, fhir,
hl7, mappings, monitoring, organisations, patient matching, synchronisation, systems,
transactions. The provider app has connection and exchange screens.

**None of them is the SHR connector.** The api-client for it is imported by
`client.ts` and nothing else; no page, component or hook references it.

So the one integration whose entire purpose is to be *gated and observed* is the one with no
observer:

| Question the operator needs answered | Available in product |
|---|---|
| Is the national connector on, and against which IG version? | **No** |
| What did we submit, when, and did it fail? | **No** |
| Can I retry a failed submission? | **No** |
| If DGHS turns it on tomorrow, does anything confirm it works? | **No** |

This is the same failure as A-01 (Access) and P-02 (Provider): **the verb exists, the read
does not.** Three products, one pattern, now measured for a third time.

## 5. Open gaps

| # | Gap | Severity |
|---|---|---|
| **CO-01** | **The SHR connector has no screen.** `status`, `submissions`, `submissions/{id}`, `store` and `retry` are all served and typed in the api-client, and nothing in either app calls them. An operator cannot tell whether the connector is disabled (the current, deliberate state), what has been submitted, or retry a failure. | **S1 — the gated integration has no gate operator** |
| CO-02 | **Patient matching has a review verb and an unclear merge guard.** `storeCandidate` and `review` exist; the acceptance says *no automatic patient merge*. Whether `review` can actually merge, or only link, is unverified — and this is the one place a wrong click unifies two people's records irreversibly. | **S1 until read** |
| CO-03 | Replay-safety is served (`inbound-messages/{id}/replay`, `exchanges/{id}/retry`) and untested. A replay that processes twice is silent data corruption. | S2 |
| CO-04 | Mapping evidence is stored (`transformations/{id}`, `content_hash` on the mapper path) but no screen proves a given outbound bundle matched its mapping at send time. | S2 |
| CO-05 | No negative test that a partner cannot read another workspace's exchanges. | S2 |

## 6. Acceptance for this product

1. An operator sees the connector state as **disabled with a reason** — not as an error, and
   not as silence — naming the IG version it targets.
2. An operator sees submissions with status, and can retry one that failed.
3. A submission while the connector is disabled returns 503 and the screen says why rather
   than showing a raw failure.
4. A patient match is only ever resolved by a human decision, and the decision keeps the
   original identifier evidence.
5. A replayed inbound message does not create a second record.
6. Negative: an agent cannot enable the connector; only configuration can.

## 7. Build order

| Step | Work | Closes |
|---|---|---|
| 1 | **SHR connector panel**: status, IG version, submissions, retry | CO-01 |
| 2 | Read the patient-match `review` action and state plainly whether it can merge | CO-02 |
| 3 | Replay idempotency test | CO-03 |
| 4 | Mapping-evidence view for a sent bundle | CO-04 |
| 5 | Negative access test across workspaces | CO-05 |

## 8. Decisions the owner must make

| ID | Decision | Blocks |
|---|---|---|
| CO-D1 | Is the connector's disabled state visible to hospital operators, or only to platform admins? | step 1 placement |
| CO-D2 | May `review` ever merge two patient identities, or only link them with an external identifier? | CO-02 — the highest-risk decision in the platform |
| CO-D3 | Who is authorised to retry a submission — any operator, or the original submitter? | step 1 |
| CO-D4 | Is the SHR scope Discharge Summary only, or full IPS (International Patient Summary)? | what the mapper targets |

Recommended defaults:

- **CO-D1** platform admins only. A hospital operator cannot fix a national connector, so
  showing them a broken one invites support calls they cannot resolve.
- **CO-D2** **link only — never merge.** A merge is irreversible, destroys provenance, and
  two patients with the same name and birth year are common in Bangladesh. Linking keeps
  both identities and both audit trails; merging keeps neither.
- **CO-D3** any operator holding the integration capability, with the retry attributed.
- **CO-D4** Discharge Summary first — it is the artefact the next team needs, and it is the
  narrowest thing that proves the pipeline end to end. IPS is the destination, not the first
  release.
