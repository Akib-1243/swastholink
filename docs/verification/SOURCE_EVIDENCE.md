# Historical source evidence — not product requirements

The following is reproduced from the supplied documents. No runtime tests were executed in this documentation revision. Earlier archive labels and test counts identify evidence only.

# Verification Report

## Documentation maintenance

This revision changes only root README and `docs/`. Earlier runtime results below are historical evidence from the source revisions named there, not newly executed full builds or cloud checks. Current release blockers remain unchanged.

## Latest source-level evidence: session and headers

Based on `SwasthoLink-Hackathon-MVP-Build-Fixed.zip`. Existing native routing, five apps, platform session guard, CSRF and protected route middleware are retained. No legacy origin-secret runtime references were found in the input. References in negative security tests and removal documentation are intentional.

- Explicit canonical browser URL, account URL, CORS allowlist and session flags in Render. Local template includes matching local cookie defaults. Existing Render `SESSION_DOMAIN` must be manually unset.
- Laravel native trusted proxy configuration accepts only explicit verified IPs/CIDRs. No addresses trusted by default; only X-Forwarded-For and X-Forwarded-Proto may be trusted. Real ingress IP ranges and forwarding behavior remain unverified. Shared IP limits are possible until verified. No new gateway or Sanctum dependency.
- Hosted CORS defaults to no origins when unset and rejects wildcard/path-bearing/insecure origins. Existing native web guard and CSRF token handshake remain. The SDK rejects caller-provided identity/forwarding headers; standard authorization, cookies and CSRF headers remain supported.
- Added isolated configuration checks to existing CI; added framework and local stack regression tests for cookies and forwarding. Executed: 28 standalone Node tests, 24 isolated PHP configuration checks, 19 R2 contract checks, 1,005 Laravel PHP syntax checks, targeted TypeScript compilation and YAML parsing passed; full framework and hosted browser tests are still release gates. Synthetic data only.

---

## Prior native migration evidence (historical)

### Native migration candidate

Baseline: `SwasthoLink-Hackathon-MVP-Final-Clean.zip` (SHA-256 `20ff0ab791294b2c6175d9639200b21b5dfcae64a1999379c1e4147030e3865a`). This revision removes the shared origin credential system at the user's direction. It is a source-level migration and tested standalone candidate, not a fully verified deployment. Do not use real patient data.

## Changes

- Removed the five frontend origin-only proxies, the Laravel origin-secret middleware, and the shared auth origin-secret helper. Replaced helper with a request-context module retaining session-cookie narrowing, origin validation and correlation IDs. No application user authorization or AI service authentication was intentionally removed. Existing protected route middleware, Laravel CSRF, rate limiting, authorization policies and private cache headers are preserved.
- Removed both obsolete environment variables from all active configuration, including Render, Turbo, CI, frontend and Laravel templates and PHP test configuration. Replace existing cloud dashboard variables manually. Negative regression assertions intentionally mention removed identifiers.
- Fixed the reported `new URL("")` build-configuration failure. Missing or blank hosted upstreams are omitted. Invalid configured origins fail with the variable name. No production localhost fallback. Hosted canonical public origin defaults to `https://swastholink.vercel.app`; local defaults remain native ports. SSR does not guess an unconfigured hosted API origin.
- Replaced origin-secret tests with direct-origin security and mount tests; retained unrelated tests. Actual full Laravel and Vitest execution is still required. The public upstreams no longer have a separate shared-secret perimeter; every protected request must independently enforce application authentication and authorization. No equivalence of runtime security is claimed until tested.
- Updated existing architecture/deployment/configuration/security/status docs. Prior verification history remains in the unchanged baseline archive. No new planning directory or dependency.

## Current-turn evidence

| Check                                                                         | Result                                                                                 |
| ----------------------------------------------------------------------------- | -------------------------------------------------------------------------------------- |
| Native routing, inventory and SDK standalone tests (Node 22 TS stripping)     | 24 passed, 0 failed                                                                    |
| Targeted TypeScript compile (native routing and URL resolver)                 | Passed                                                                                 |
| R2 standalone contract checks                                                 | 19 passed                                                                              |
| pgvector adapter unit tests (mock DB)                                         | 9 passed                                                                               |
| PHP syntax checks                                                             | 1,004 files passed; revised direct-origin test rechecked                               |
| Python source parsing                                                         | 200 files passed                                                                       |
| Render/CI YAML, Turbo JSON, PHPUnit XML parsing                               | Passed                                                                                 |
| Existing page files                                                           | 190/190 byte-identical                                                                 |
| pnpm, Composer, uv lockfiles                                                  | Byte-identical                                                                         |
| Full Next.js builds, full Vitest and Laravel tests                            | Not run: pnpm/Composer and installed dependencies unavailable; Node 22 vs declared 24+ |
| Full FastAPI tests                                                            | Not run: Python 3.13 vs declared 3.14; dependencies not installed via locked workflow  |
| Actual Vercel rewrites, login/CSRF/session, direct-origin negative/role tests | Not verified                                                                           |
| Live Neon, R2, AI and RAG                                                     | Not verified; AI runtime integration remains incomplete                                |

## Deploy safely

1. Use the existing deployment guide. In Vercel, delete obsolete shared origin credential variables from all five projects. Web can be built first with only the canonical URL; add the actual HTTPS upstream origins as services are deployed and rebuild Web. Configure `API_INTERNAL_URL` on apps needing SSR sessions/API access. Missing routes will not be forwarded. Use a separate isolated preview environment; do not point test traffic at real data.
2. Redeploy Laravel on Render using the new source; remove the two obsolete dashboard variables. Keep Laravel APP_KEY, session security, database TLS, R2 credentials and separate AI service credentials. Do not switch to a local application environment in production.
3. Before hosted release, run full frozen installs, builds, all application/security tests (including `DirectOriginSecurityTest`) and browser integration; verify direct upstreams reject anonymous/unauthorized protected requests and that valid sessions/CSRF/rate limits/cookies/role boundaries work through Web. Direct origins are reachable by design. Do not use real health data. Free-tier limits and model costs still apply.
4. Rollback: restore the last tested Git revision and its matching cloud configuration. This change does not modify migrations, actual accounts, cloud databases or stored objects. Do not perform a destructive data rollback.

## File inventory

2813 baseline files; 2807 final files; 53 modified, 9 removed, 3 added (including renamed helper/tests).

### Removed

- `apps/account/src/proxy.ts`
- `apps/account/tests/unit/gateway.test.ts`
- `apps/admin/src/proxy.ts`
- `apps/portal/src/proxy.ts`
- `apps/provider/src/proxy.ts`
- `apps/web/src/proxy.ts`
- `packages/auth/src/server/gateway.ts`
- `services/api/app/Http/Middleware/VerifyGateway.php`
- `services/api/tests/Feature/Security/GatewayTest.php`

### Added

- `apps/account/tests/unit/mount.test.ts`
- `packages/auth/src/server/request-context.ts`
- `services/api/tests/Feature/Security/DirectOriginSecurityTest.php`

### Modified

- `.github/workflows/ci.yml`
- `AGENTS.md`
- `README.md`
- `apps/account/.env.example`
- `apps/account/src/config/env.ts`
- `apps/account/src/lib/api/server.ts`
- `apps/admin/.env.example`
- `apps/admin/src/config/env.ts`
- `apps/admin/src/lib/api/server.ts`
- `apps/portal/.env.example`
- `apps/portal/src/config/env.ts`
- `apps/portal/src/lib/api/server.ts`
- `apps/provider/.env.example`
- `apps/provider/src/config/env.ts`
- `apps/provider/src/lib/api/server.ts`
- `apps/web/.env.example`
- `apps/web/native-routing.ts`
- `apps/web/src/config/env.ts`
- `apps/web/src/lib/api/server.ts`
- `docs/README.md`
- `docs/architecture/ARCHITECTURE_DECISIONS.md`
- `docs/architecture/INTEGRATION_MAP.md`
- `docs/development/CONFIGURATION.md`
- `docs/development/DEPLOYMENT_GUIDE.md`
- `docs/development/DEVELOPMENT_GUIDE.md`
- `docs/development/TESTING_STRATEGY.md`
- `docs/development/VERIFICATION_REPORT.md`
- `docs/mvp/IMPLEMENTATION_STATUS.md`
- `docs/mvp/MVP_ACCEPTANCE_CRITERIA.md`
- `docs/mvp/MVP_DEMO_GUIDE.md`
- `docs/security/AUTHENTICATION.md`
- `docs/security/SECURITY_PRIVACY.md`
- `packages/auth/src/redirects/application-url.ts`
- `packages/auth/src/server/get-session.ts`
- `packages/auth/src/server/index.ts`
- `packages/auth/tests/auth.test.ts`
- `packages/auth/tests/server.test.ts`
- `render.yaml`
- `services/api/.env.example`
- `services/api/.env.testing.example`
- `services/api/app/Http/Controllers/HealthCheckController.php`
- `services/api/bootstrap/app.php`
- `services/api/config/app.php`
- `services/api/phpunit.xml`
- `system-design/CAPACITY_PLANNING.md`
- `system-design/DEPLOYMENT_ARCHITECTURE.md`
- `system-design/HIGH_LEVEL_DESIGN.md`
- `system-design/LOW_LEVEL_DESIGN.md`
- `system-design/SECURITY_ARCHITECTURE.md`
- `system-design/SYSTEM_DESIGN_ACCEPTANCE.md`
- `system-design/SYSTEM_DESIGN_DECISIONS.md`
- `tests/integration/native-routing.test.mjs`
- `turbo.json`

## Build-routing hotfix

The supplied error log still executes the unhandled empty-URL path; the Native Final archive already skips absent hosted upstreams. This hotfix additionally permits explicitly configured loopback canonical URLs for local production-mode builds while rejecting loopback in hosted Vercel builds when system environment variables are exposed. Keep Vercel system environment variables enabled. `VERCEL` and `VERCEL_ENV` are tracked by Turbo.

Checks run for this revision: 26 routing/inventory/SDK Node tests passed (including blank origins and local/hosted distinction); targeted TypeScript strict compilation passed. Full Next.js build was not run: dependency installation and declared Node toolchain unavailable. Prior backend/cloud security release blockers remain. No live deployment changed.
