# SwasthoLink — Authentication

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

**Scope guard:** This guideline elaborates the supplied [master documentation](../../README.md). It does not authorize changes to existing routes, features, schemas or architecture. Unresolved choices require explicit reconciliation.

## Approved direction; physical mechanism gated

Laravel is identity authority. Use one centralized Laravel-owned opaque server-side session at the target origin swastholink.vercel.app; PostgreSQL-backed compatible session storage, Secure HttpOnly host-only cookie with path / and SameSite Lax candidate. Existing user_sessions digest contract and account_tokens handoff remain intact. Native framework session storage versus existing custom digest mechanism must be reconciled against actual source and schema before implementation; do not add duplicate stores or remove handoff routes/workflows. Server adapters/BFF may remain where existing functionality requires them. Avoid broad parent-domain cookies and browser localStorage tokens. Account login verifies password with Laravel-supported adaptive hash; rotate session at login and privilege change. CSRF protection required for cookie-authenticated writes, exact-origin checks and SameSite appropriate to flow. No second auth provider without ADR.

## Flows

| Flow             | Steps                                                                                                  | Failure                                               |
| ---------------- | ------------------------------------------------------------------------------------------------------ | ----------------------------------------------------- |
| Register         | Validate unique normalized email, display name, password; create identity; send verification challenge | Generic duplicate response as appropriate; rate limit |
| Login            | Verify credentials and active status, rotate session, return identity context                          | Generic invalid credentials; no account enumeration   |
| Handoff          | Allowlisted target app, nonce/state, one-time short-lived code, server exchange                        | Reject replay, expired code or mismatched target      |
| Verify email     | Digest token, purpose, expiry, atomic consume                                                          | Invalid/expired, controlled resend                    |
| Password reset   | Generic request, one-time challenge, update hash, revoke sessions                                      | Never log token; reject replay                        |
| Logout           | Revoke current session and clear cookie                                                                | Idempotent; no retained private cache                 |
| Workspace switch | Validate active membership and refresh capabilities                                                    | Deny missing or revoked membership                    |

## Proposed defaults to confirm

Candidate targets approved for compatibility testing: ordinary idle 120 minutes, privileged idle 30 minutes, absolute 12 hours, sensitive-operation freshness 10 minutes, password reset 30 minutes. Rate-limit by account/network; adaptive password hashing; MFA before real privileged production use. Preserve existing password, challenge and handoff contract values until reconciled; no real data in MVP. Store only token digest and expiry; protect secrets. No passwords or tokens in URLs except unavoidable one-time link, immediately consume and redirect; no-referrer and no-store. Safe return URLs restrict origins/path; reject protocol-relative URLs. Account routes and API methods are in MVP_ROUTES.

## Tests

Session fixation, expiry, revocation, concurrent token consumption, CSRF, redirect abuse, credential stuffing throttling, disabled identity, missing membership and cross-app logout. Current auth is fail-closed until backend endpoints implemented.

## Single-origin acceptance gate

All five apps resolve current Laravel session; no separate identity provider or browser localStorage tokens. Rotate at login and privilege changes; revoke centrally on logout and applicable account changes; clear private caches on all apps. Cookie forwarding must preserve separate Set-Cookie headers, never log them. Enforce CSRF on cookie-authenticated writes including login/logout, exact origin checks, safe internal return paths. Preserve one-time state-bound handoff and atomic token consumption when existing workflows require it; same-origin navigation is not authorization. Test actual two-app login/logout, replay, revoked sessions, SSR cookie forwarding, direct origin rejection and cross-workspace isolation before rolling out remaining apps. Block deployment if the existing schema cannot support the selected mechanism without an unapproved change.

## F01 — physical session reconciliation gate

The MVP schema introduction explicitly treats `user_sessions` and `account_tokens` as target alternatives to framework storage, not a mandate for duplicate stores. Preserve both documented definitions and existing workflows; inspect migrations, guards, session driver, token consumers, reset and handoff implementations before selecting the physical adapter. Record which store is authoritative and how existing contracts map to it. Do not implement two independent active session authorities or discard account-token purposes. Centralized Laravel identity and one opaque host-only browser session remain the approved direction. If existing handoff is necessary, retain its one-time state-bound server exchange and replay protection; do not add a second login authority. If compatibility requires a protected schema or operation change, block and request approval.

Test login in Account and protected navigation to Portal, server-side cookie forwarding, session rotation, CSRF including login/logout, expiry, account suspension, cross-app logout and concurrent revocation. Browser UI guards do not establish authorization. Candidate timing values remain candidates until tested; existing contract semantics take precedence.

## Native routing migration status

Existing Laravel production gateway enforcement is deliberately unchanged. The native Web rewrite candidate does not establish trusted origin credentials. The local native environment uses the existing local gateway-disabled behavior, not a cloud security bypass. Before production cutover verify direct-origin access, forged headers, session rotation/revocation, CSRF, patient/workspace/Admin restrictions, SSR cookie forwarding, redirects, multiple Set-Cookie fields and no public caching. Do not disable gateway enforcement on a hosted service to make it work. Retain existing authentication and handoff contracts. See [deployment gates](../development/DEPLOYMENT_GUIDE.md).
