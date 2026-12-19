# SwasthoLink — Authentication

**Status:** Specification; implementation and release evidence are tracked separately.

## Current implementation and target

Laravel is the identity authority. The current source uses the native `web` guard, framework database sessions and CSRF middleware (not Sanctum). All applications share one browser origin. The session cookie is `swastholink-session`, encrypted session storage is enabled, and hosted cookies are Secure, HttpOnly, host-only, SameSite=Lax, path `/`. The browser SDK obtains a CSRF token from `/api/v1/auth/csrf` and sends `X-CSRF-TOKEN` with credentialed requests. The framework's readable CSRF cookie is separate from the HttpOnly session cookie. SSR forwards only the selected session cookie and validated request ID to the configured API origin; missing configuration fails closed for protected flows.

Keep one session authority. Preserve existing handoff and token contracts; candidate `user_sessions` and `account_tokens` schema definitions do not mandate a second active session store. Rotate sessions on login and applicable privilege changes, enforce CSRF and validate safe redirects. Complete cross-app session, token and revocation behavior must be verified. No separate identity provider or browser-local-storage access tokens.

### Served today (19 December 2026)

Laravel serves CSRF, register, login, session, logout, password forgot/reset/change/confirm, email verify/resend/change, sessions, devices and sign-in history in `routes/modules/platform.php`. MFA, phone verification and workspace switching are not served. All five apps resolve the same Laravel session on the server. Account hosts sign-in. Portal, provider and admin send a signed-out visitor there with a safe `returnTo`. Account, portal, provider and admin have a sign-out control, and web's header shows the signed-in state and signs out. Menus are not filtered by capability; Laravel refuses each request. See [implementation status](../verification/IMPLEMENTATION_STATUS.md) and [open gaps](../verification/OPEN_GAPS.md#authentication-across-the-five-apps).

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

Candidate targets approved for compatibility testing: ordinary idle 120 minutes, privileged idle 30 minutes, absolute 12 hours, sensitive-operation freshness 10 minutes, password reset 30 minutes. Rate-limit by account/network; adaptive password hashing; MFA before real privileged production use. Preserve existing password, challenge and handoff contract values until reconciled; no real health data until the production release gates pass. Store only token digest and expiry; protect secrets. No passwords or tokens in URLs except unavoidable one-time link, immediately consume and redirect; no-referrer and no-store. Safe return URLs restrict origins/path; reject protocol-relative URLs. Account routes and API methods are in the [full route registry](../api/ROUTE_REGISTRY.md).

## Tests

Session fixation, expiry, revocation, concurrent token consumption, CSRF, redirect abuse, credential stuffing throttling, disabled identity, missing membership and cross-app logout. Current auth is fail-closed until backend endpoints implemented.

## Single-origin acceptance gate

All five apps resolve current Laravel session; no separate identity provider or browser localStorage tokens. Rotate at login and privilege changes; revoke centrally on logout and applicable account changes; clear private caches on all apps. Cookie forwarding must preserve separate Set-Cookie headers, never log them. Enforce CSRF on cookie-authenticated writes including login/logout, exact origin checks, safe internal return paths. Preserve one-time state-bound handoff and atomic token consumption when existing workflows require it; same-origin navigation is not authorization. Test actual two-app login/logout, replay, revoked sessions, SSR cookie forwarding, direct origin rejection and cross-workspace isolation before rolling out remaining apps. Block deployment if the existing schema cannot support the selected mechanism without an unapproved change.

## F01 — physical session reconciliation gate

The database schema introduction explicitly treats `user_sessions` and `account_tokens` as target alternatives to framework storage, not a mandate for duplicate stores. Preserve both documented definitions and existing workflows; inspect migrations, guards, session driver, token consumers, reset and handoff implementations before selecting the physical adapter. Record which store is authoritative and how existing contracts map to it. Do not implement two independent active session authorities or discard account-token purposes. Centralized Laravel identity and one opaque host-only browser session remain the approved direction. If existing handoff is necessary, retain its one-time state-bound server exchange and replay protection; do not add a second login authority. If compatibility requires a protected schema or operation change, block and request approval.

Test login in Account and protected navigation to Portal, server-side cookie forwarding, session rotation, CSRF including login/logout, expiry, account suspension, cross-app logout and concurrent revocation. Browser UI guards do not establish authorization. Candidate timing values remain candidates until tested; existing contract semantics take precedence.

## Native routing migration status

Native routing uses existing Laravel session authentication, not shared origin credentials. Treat every frontend and API origin as public. SSR forwards only the validated session cookie and correlation ID to its fixed configured API origin. Missing server API configuration fails closed for protected workflows. Retain CSRF, session rotation/revocation, role/patient/workspace restrictions, no-store and independent service credentials. Before hosted release verify direct-origin requests, forged headers, full browser cookie/redirect behavior and all existing authorization tests. See [deployment](../development/DEPLOYMENT_GUIDE.md).
