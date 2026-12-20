# SwasthoLink Health

**Status:** specification v1 · 20 December 2026 · supersedes the 19-line stub.
**Method:** route inventory, resource fields and portal screens read from source this session.

Health is the patient's own record. Unlike every other product, its correctness is judged by
someone with **no clinical training** reading their own body's history, often while anxious.
That changes what "correct" means: a number is not enough, the reader must know **where the
number came from**. The product doc's middle acceptance clause is exactly this:

> **Acceptance, verbatim:** *"Prevent cross-patient disclosure; distinguish patient-entered
> and clinician-verified data; verify revocation across document views."*

Three promises again, and this product is the hardest of the twelve because all three are
about *absence* — no leak, no false attribution, no stale grant.

## 1. Actors

| Actor | May | May never |
|---|---|---|
| Patient | read own records, enter own measurements, grant or revoke sharing, delegate to a family member, generate a health passport | read another patient's record; edit a clinician's verified entry |
| Authorised delegate | read exactly what the grant covers, for as long as it lasts | read outside the grant; act on the patient's behalf beyond it |
| Clinician (in a consented workspace) | add clinician-verified entries | overwrite what a patient entered, silently |
| Platform | — | read records without a consent artefact |

## 2. Two kinds of fact, and why the distinction is load-bearing

```
Clinician-verified        a professional recorded it, inside a workspace, under a consent
Patient-entered           the patient recorded it themselves
Device-reported           a device recorded it (a subset of patient-side)
External-imported         another system recorded it, then it was imported
```

The system encodes this in **two different places**, and they are not the same vocabulary:

| Layer | Field | Values today |
|---|---|---|
| `PatientRecord` | `source_kind` | `clinician`, `external_system` |
| `HealthMeasurement` | `source` | `manual`, `device` |

**A patient-entered clinical record is not representable.** `CreatePatientRecord` writes
`source_kind` as the literal `'clinician'` for a normal entry and `'external_system'` for an
import; there is no third value. So the record layer can say *a clinician wrote this* or *a
machine imported this*, but not *the patient wrote this*.

Measurements do better. `HealthMeasurementResource` exposes three fields precisely for this:

```php
'source'            => $measurement->source->value,          // manual | device
'deviceLabel'       => $measurement->device_label,
'recordedByPatient' => $measurement->patient->user_id === $measurement->recorded_by,
```

`recordedByPatient` is the important one: it is computed server-side by comparing the
patient's account to the recording user, so provenance cannot be inferred wrongly on the
client.

## 3. What the API already serves

**34 routes** in `routes/modules/personal-health.php`, covering eight subdomains:

| Group | Routes | Lifecycle verbs |
|---|---|---|
| Health profile / timeline / graph | 3 | read-only projections |
| Health passport | 2 | read, **generate** |
| Health monitoring (plans) | 9 | store, **pause, resume, end**, record measurement |
| Preventive health | 6 | store, **complete, decline, cancel** |
| Maternal health | 5 | store, **complete, end** |
| Family members | 4 | store, **revoke** |
| Patient relationships (delegates) | 6 | store, **accept, decline, revoke** |

That is a genuine consent machinery: a delegate relationship can be invited, accepted,
declined and revoked, and a family member can be revoked independently.

## 4. What the patient screens already are

The portal carries **41 pages** under `health/` and `health-tracking/`, plus six under
`family/`. They are not stubs — each area has `api/ components/ hooks/ schemas/ utils/`
and the list screens are server components over `get*` functions:

`health/{overview, timeline, records, records/[recordId], conditions, diagnoses, allergies,
immunizations, medications, prescriptions, lab-reports, diagnostics, imaging, procedures,
vitals, care-plans, documents, graph, passport, medical-history}` and
`health-tracking/{monitoring, monitoring/[metricId], maternal, maternal/[episodeId],
preventive}`.

`health-record-details.tsx` already renders provenance for records: **"Source type:
Clinician / External system"**, plus workspace, recorder, version and, when imported, the
external system, resource type and external id. That is a good, honest record view.

## 5. Measured gaps

| # | Gap | Severity |
|---|---|---|
| **H-01** | **Measurements are shown without provenance.** `MeasurementCard` renders the value, the target position and the time — and **ignores `source`, `deviceLabel` and `recordedByPatient` entirely**, even though all three are served. A patient reading a blood-pressure history cannot tell a hand-typed reading from a device reading, or their own entry from one made on their behalf. This is the acceptance clause's *"distinguish patient-entered and clinician-verified data"*, unmet in the one place it matters most. | **S1** |
| **H-02** | **A patient-entered clinical record cannot be represented.** `source_kind` is `clinician \| external_system`; `CreatePatientRecord` hardcodes `'clinician'`. If a patient ever contributes to the record layer, the system would have to label it as clinician-authored — a false attestation. Backend change: a third enum value plus an authorisation rule. | **S1 — latent, becomes active the moment patient entry ships** |
| H-03 | **Cross-patient disclosure has no test.** Delegation exists (`patient-relationships` accept/decline/revoke, `family-members` revoke) and access is presumably scoped server-side, but no test asserts that delegate A cannot read patient B. The acceptance names this first. | S2 |
| H-04 | **Revocation is not verified across document views.** The acceptance explicitly demands *"verify revocation across document views"* — a revoked consent must also hide already-loaded documents. Untested. | S2 |
| H-05 | `health/graph` and `health/passport` exist; whether a generated passport carries an expiry and a provenance stamp is unverified. | S3 |

## 6. Acceptance for this product

1. Every measurement states whether it was **entered by hand**, **reported by a device**
   (named), or **recorded on the patient's behalf**.
2. A record view states `clinician` vs `external system` and names the workspace and author.
3. Revoking a consent or a delegate removes access on the **next request**, including
   record views already reachable by link.
4. A delegate sees exactly the scope granted and nothing else.
5. Negative: delegate A reading patient B returns 404/403, never an empty list implying
   "no records".

## 7. Build order

| Step | Work | Closes |
|---|---|---|
| 1 | **Measurement provenance** on the card: manual / device (named) / recorded on your behalf | H-01 |
| 2 | A third `source_kind` for patient-authored records, plus the authorisation rule | H-02 |
| 3 | A negative test that a delegate cannot read another patient | H-03 |
| 4 | Revocation reflected across document views | H-04 |
| 5 | Passport expiry and provenance stamp | H-05 |

## 8. Decisions the owner must make

| ID | Decision | Blocks |
|---|---|---|
| H-D1 | May a patient record their own clinical data (symptoms, notes) into the record layer, or only measurements? | H-02 scope |
| H-D2 | Does a delegate see a read-only view, and may they enter measurements on the patient's behalf? | H-01 wording, H-03 |
| H-D3 | How long does a health passport stay valid, and who may verify it? | H-05 |
| H-D4 | When a delegate's grant is revoked, do they lose access to documents already opened? | H-04 |

Recommended defaults: **H-D1** measurements only for now — a clinician note has legal weight a
self-report does not, and mislabelling the two is worse than not offering it. **H-D2**
read-only, with recording-on-behalf permitted only for a named delegate and always labelled
as such by `recordedByPatient`. **H-D3** 30 days, verifiable by any signed-in professional.
**H-D4** yes — revocation is server-side and the document view re-checks on load.
