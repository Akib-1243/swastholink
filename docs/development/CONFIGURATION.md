# SwasthoLink — Configuration

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

**Scope guard:** This guideline elaborates the supplied [master documentation](../../README.md). It does not authorize changes to existing routes, features, schemas or architecture. Unresolved choices require explicit reconciliation.

## Ownership and environment matrix

| Variable                                                                  | Owner                                | Exposure                                                                               |
| ------------------------------------------------------------------------- | ------------------------------------ | -------------------------------------------------------------------------------------- |
| NEXT_PUBLIC_API_URL                                                       | apps                                 | Public origin only                                                                     |
| NEXT_PUBLIC_WEB_URL / ACCOUNT_URL / PORTAL_URL / PROVIDER_URL / ADMIN_URL | apps (each with NEXT_PUBLIC_ prefix) | Public origins                                                                         |
| NEXT_PUBLIC_APP_URL                                                       | each app                             | Public                                                                                 |
| API_INTERNAL_URL                                                          | app server                           | Server only                                                                            |
| APP_ENV, APP_DEBUG                                                        | Laravel                              | Debug false in release                                                                 |
| APP_KEY                                                                   | Laravel                              | Secret                                                                                 |
| DB_CONNECTION, DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD             | Laravel                              | Credentials private                                                                    |
| REDIS_HOST                                                                | Laravel                              | Internal                                                                               |
| AI_SERVICE_URL, AI_SERVICE_TOKEN, AI_ENABLED                              | Laravel/AI                           | Token secret                                                                           |
| AI_HEALTH_PROBE_TOKEN                                                     | Laravel                              | Separate secret                                                                        |
| ALLOW_ISOLATED_TESTS                                                      | Local integration harness            | Explicit opt-in for disposable local test stack only; not a public application feature |
| CORS_ALLOWED_ORIGINS                                                      | Laravel                              | Exact allowed origins                                                                  |

Names above follow guide/archive; inspect actual templates before use. Proposed ports web 3000, account 3001, portal 3002, provider 3003, admin 3004, API 8000, AI 8001 private. Compose postgres:5432/redis:6379 internal; localhost differs inside container. Do not put credentials in NEXT_PUBLIC variables. Build-time public env must be set before Next build. Separate dev/test/release environment and keys. Validate required variables on startup; exclude dedicated demo functionality from public release. Do not copy real .env into ZIP or image. Root config includes pnpm-workspace.yaml, turbo.json, compose.yaml, prettier; nested config packages own TS/ESLint. Check manifests and lockfiles with actual installed toolchain. Do not silently bypass frozen locks.

## Application of this guideline

The variable matrix is a documented candidate, not a verified environment template. Compare existing manifests before using it; do not introduce or rename variables solely to match this document.

## D15 — canonical environment and secrets

Hosted public origin `https://app.swastholink.workers.dev`; existing NEXT_PUBLIC_WEB_URL = origin, ACCOUNT/PORTAL/PROVIDER/ADMIN URLs = origin plus respective mount. NEXT_PUBLIC_APP_URL = each app's canonical mounted URL; NEXT_PUBLIC_API_URL follows the existing SDK's prefix convention (avoid duplicate `/api/v1`). Existing variable names are retained. API_INTERNAL_URL is server-only trusted upstream or canonical gateway. CORS exact canonical origin, no wildcard credentials. Cookie host-only, path `/`, Secure for hosted HTTPS. Stable Laravel APP_KEY across replicas, separate local/test/demo keys; no secrets in public build env. Worker stores fixed upstreams and gateway secret in server configuration; Laravel verifies trusted gateway credential independently of user authorization. AI service token separate from gateway/probe token; model key only FastAPI; DB/storage credentials only Laravel. Exact new binding names require source reconciliation; no actual env files or keys created. Database/cache/queue drivers depend on verified existing implementation. Hosted release excludes dedicated demo functionality. AI synthetic evaluation is local/testing only.

## F07 — environment reconciliation worksheet

For each existing key record actual consumer path, template path, owner, build-time/runtime, visibility, local/test/hosted value class, requiredness and startup validation outcome. Use redacted values only. Public URLs must use the canonical origin and approved mounts; internal URLs use fixed trusted upstreams. Do not copy secrets into public build variables, logs, artifacts or example files. Verify cookie/CSRF settings, stable per-environment APP_KEY, database TLS and driver choices, gateway token distinct from AI token and probe token, model key restricted to FastAPI. Isolated test fixtures are not authorization bypass. Exact names and values remain pending source reconciliation.
