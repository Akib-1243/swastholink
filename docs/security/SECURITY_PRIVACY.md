# SwasthoLink — Security & Privacy

**Status:** Specification; implementation and release evidence are tracked separately.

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

Development and test use synthetic patients only. Production data, credentials and integrations require approved activation and separate protected environments. Minimize fields, separate public catalogue projections, enforce consent purpose and expiry. Use TLS, encryption at rest as appropriate, managed secrets and restricted database roles. No patient content in analytics, error telemetry, browser cache, URLs or shared logs. Use append-only audit metadata, restricted access and approved retention. Define deletion/retention, legal basis, data residency, incident reporting, clinical record policy and Bangladesh-specific obligations with qualified review before real deployment; no compliance certification claimed.

## Incident procedure

Contain affected service, revoke credentials and sessions, preserve evidence safely, identify scope, notify responsible owner and follow applicable approved obligations, remediate and test, document incident. Do not expose patient details in reports. Disable demo flag in public production; fail closed when policy dependencies unavailable.

## D09/D11 — public-origin security and documents

Require TLS, exact-origin CSRF/CORS, server-held secrets and authenticated upstreams; direct origin access must not bypass policy. Private R2 object storage with Laravel-controlled metadata and access; candidate PDF/JPEG/PNG, 10 MiB, 60s signed URL only if compatible with existing document contracts. Validate content and size; opaque filenames and keys; no public evidence bucket, no raw logs. Signed URLs remain usable until expiry; use mediated access for immediate revocation. No new storage fields or types authorized. Synthetic-only hosted demo; MFA before real privileged production use.

## F03/F07 — origin and secrets verification

Apply application authorization at all direct and rewritten endpoints. Use fixed upstreams, never grant authority from forwarded identity/IP headers, and authenticate Laravel-to-AI independently with distinct service credentials. Test anonymous and unauthorized direct requests, missing/wrong service credentials, CSRF and tenant/patient boundaries. CORS and hidden provider URLs are not authorization. Preserve minimal health responses. Redact secrets, private payloads and Set-Cookie values; verify cache isolation before hosted release.
