# SwasthoLink — Security & Privacy

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

**Scope guard:** This guideline elaborates the supplied [master documentation](../../README.md). It does not authorize changes to existing routes, features, schemas or architecture. Unresolved choices require explicit reconciliation.

## Threat model and controls

| Threat                   | Control                                                                             | Evidence required                           |
| ------------------------ | ----------------------------------------------------------------------------------- | ------------------------------------------- |
| IDOR/cross-tenant access | Scoped queries + Laravel policies + consent                                         | Negative tests across patient/workspace IDs |
| Session theft            | Secure cookies, token digest, rotation, revocation                                  | Cookie and replay tests                     |
| CSRF/XSS                 | CSRF protection, output encoding, CSP, no unsafe HTML                               | Browser tests                               |
| Injection                | Parameterized queries, validation, allowlisted filters                              | Malformed request tests                     |
| SSRF                     | Approved external hosts, blocked private metadata/redirect targets, egress controls | Reject unapproved URL                       |
| Document malware         | Size/type limits, quarantine, scan, private storage                                 | Unsafe file rejected                        |
| Sensitive logs           | Redaction, correlation IDs, restricted audit                                        | Inspect logs for synthetic secrets          |
| AI injection             | Treat record content as data, bounded context, no tool execution                    | Adversarial synthetic fixtures              |
| Data loss                | Encrypted backup and restore drill                                                  | Restore evidence                            |

## Data governance

MVP uses synthetic patients only; no actual records, real credentials or production integration. Minimize fields, separate public catalogue projections, enforce consent purpose and expiry. Use TLS, encryption at rest as appropriate, managed secrets and restricted database roles. No patient content in analytics, error telemetry, browser cache, URLs or shared logs. Use append-only audit metadata, restricted access and approved retention. Define deletion/retention, legal basis, data residency, incident reporting, clinical record policy and Bangladesh-specific obligations with qualified review before real deployment; no compliance certification claimed.

## Incident procedure

Contain affected service, revoke credentials and sessions, preserve evidence safely, identify scope, notify responsible owner and follow applicable approved obligations, remediate and test, document incident. Do not expose patient details in reports. Disable demo flag in public production; fail closed when policy dependencies unavailable.

## D09/D11 — gateway and documents

Require TLS, exact-origin CSRF/CORS, server-held secrets and authenticated upstreams; direct origin access must not bypass policy. Private Supabase object storage with Laravel-controlled metadata and access; candidate PDF/JPEG/PNG, 10 MiB, 60s signed URL only if compatible with existing document contracts. Validate content and size; opaque filenames and keys; no public evidence bucket, no raw logs. Signed URLs remain usable until expiry; use mediated access for immediate revocation. No new storage fields or types authorized. Synthetic-only hosted demo; MFA before real privileged production use.

## F03/F07 — origin and secrets verification

Authenticate gateway-to-upstream and server-to-server calls independently from user authority. Strip spoofed headers, use fixed upstreams and distinct secrets, deny direct protected origin access and test missing/wrong credentials. Never rely on hidden provider URLs or CORS alone. Preserve minimal existing health behavior where required; no sensitive output. Redact credentials, private payloads and Set-Cookie values; verify cache isolation and secret ownership before hosted release.
