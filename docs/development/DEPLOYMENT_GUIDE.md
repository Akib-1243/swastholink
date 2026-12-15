# SwasthoLink — Deployment Guide

**Native routing candidate; full release verification remains pending.** See [verification evidence](VERIFICATION_REPORT.md). The custom shared origin credential has been removed. Direct upstream requests must pass the same application authentication, CSRF and authorization as requests through Web. Do not publish private workflows until tested in an isolated environment.

## Target resources

| Platform      | Resource                                                                                |
| ------------- | --------------------------------------------------------------------------------------- |
| GitHub        | One monorepo                                                                            |
| Vercel        | Five projects from apps/web, apps/account, apps/portal, apps/provider, apps/admin       |
| Render        | Existing Laravel and FastAPI Docker services using render.yaml                          |
| Neon          | One external PostgreSQL database with separate migration/runtime and AI roles, pgvector |
| Cloudflare R2 | One private bucket, scoped server-only credentials                                      |

Canonical browser origin: `https://swastholink.vercel.app`. Web `/`; Account `/account`; Portal `/portal`; Provider `/provider`; Admin `/admin`. Laravel retains `/api/*`, including `/api/v1`; FastAPI is not browser-routed. A separate gateway service is not part of the target. Free-first is conditional on account eligibility, quotas, cold starts, storage and model-provider costs. Use synthetic data only. Check actual provider terms: [Vercel](https://vercel.com/docs/plans), [Render](https://render.com/docs/free), [Neon](https://neon.com/pricing), [R2](https://developers.cloudflare.com/r2/pricing/).

## 1. Neon and restricted database access

The previously supplied Neon console showed branch `production` (default), compute `Primary`, database `neondb` and owner `neondb_owner`. Use that branch only if it is an isolated synthetic hackathon project. The branch name is not a connection parameter: choose it in the Connect dialog and copy its **direct** endpoint hostname (pooling off initially). Idle compute is expected; reconnect on wakeup. Do not create a second database merely to match the local default name.

The Render Blueprint now defaults to `DB_DATABASE=neondb` and `DB_USERNAME=swastholink_api`. Set `DB_HOST` to the actual direct host, `DB_PASSWORD` to the runtime role password; keep `DB_URL` unset, `DB_PORT=5432`, `DB_SSLMODE=verify-full`, and `DB_SSLROOTCERT=/etc/ssl/certs/ca-certificates.crt`. Local defaults remain separate. Never put the owner password in the HTTP service.

For a new isolated project, execute the contents of `services/api/database/neon-roles.sql` once in the Neon SQL Editor as `neondb_owner`. If any roles already exist, review them first; do not blindly reset them. In an authenticated direct `psql` owner session set distinct passwords with `\password swastholink_api` and `\password swastholink_ai`. Password entry is interactive; do not paste passwords into SQL files or commit connection strings. SQL role creation avoids assigning elevated provider-created role memberships by default. Review the actual privileges before use.

For initial schema setup use a trusted local shell with the owner connection in an ignored Laravel environment file (never in the hosted HTTP service). From `services/api`, run `php artisan migrate --force`; verify the target database before applying migrations. Use the owner `psql` connection to execute the existing grant scripts and vector schema, in order, from the repository root:

```bash
# PGHOST/PGDATABASE/PGUSER/PGSSLMODE/PGSSLROOTCERT set in your private shell;
# psql prompts for the owner password if needed. Use the direct endpoint.
psql -X -v ON_ERROR_STOP=1 -v runtime_role=swastholink_api -f services/api/database/runtime-grants.sql
psql -X -v ON_ERROR_STOP=1 -f services/ai/scripts/pgvector-schema.sql
psql -X -v ON_ERROR_STOP=1 -v ai_role=swastholink_ai -f services/ai/scripts/pgvector-runtime-grants.sql
```

To create the first platform administrator, register and verify the account through the application, then run `php artisan admin:bootstrap <email>` once from the same trusted shell. It requires an active, verified account, records a `role.grant` audit event without an actor, and refuses once any account holds the role. There is no HTTP equivalent. Verification requires a working mail provider, which the Blueprint does not configure yet. To undo a mistaken grant, have a second administrator revoke it in the console.

Apply migration `2026_12_15_000001_create_platform_access_tables` and reapply `runtime-grants.sql` before deploying code that uses it: sign-in writes to `devices`. Change a role's permissions with `php artisan authorization:permission {grant|revoke} {role} {capability}` from the same trusted shell, and update `RoleSeeder` to match.

Migration `2026_12_15_000002_extend_healthcare_network_tables` also adds the `catalog.manage` permission to an existing `platform_admin` role. Reapply `runtime-grants.sql` after it, then run `php artisan db:seed --class=ReferenceDataSeeder --force` once to load the starting specialties; running it again changes nothing that exists. Migration `2026_12_15_000003_create_healthcare_catalog_tables` follows the same three steps; the seeder then also adds the starting services and tests. Migration `2026_12_15_000004_create_patient_access_tables`, `2026_12_15_000005_create_clinical_entry_tables`, `2026_12_15_000006_create_health_passport_and_share_tables`, `2026_12_15_000007_create_diagnostic_result_and_exchange_tables` and `2026_12_15_000008_add_laboratory_details_to_observations` need only the migration and the grants.

Run `php artisan platform:maintain` daily. It closes expired access, deletes refused FHIR bundles after seven days, seals each finished day of audit events in `audit_checkpoints`, and fails if a sealed day has changed. Laravel's scheduler lists it, but the Blueprint runs no scheduler yet, so nothing runs it automatically.

Afterward, reconnect independently as each runtime role using verified TLS, not the owner, and run `psql -X -v ON_ERROR_STOP=1 -f services/api/database/neon-runtime-check.sql`. The read-only checks verify selected grants and the vector operator; they do not prove all authorization or TLS properties. Remove owner credentials from local runtime config after migration. Never enable FastAPI persistence just because the schema exists.

Use a direct connection for controlled migrations and `verify-full` TLS with a trusted CA bundle. Use real provider-issued hosts and a separate non-owner role for Laravel HTTP. Do not run migrations automatically from each HTTP instance. The repository's existing business migrations must be applied once by a migration owner; then apply `services/api/database/runtime-grants.sql` with the reviewed runtime role. Review existing membership and table restrictions; a grant script does not remove inherited elevated privileges or prove least privilege. Test actual restrictions. Set the runtime connection in Render, not the owner credential. Rotate credentials if exposed. If existing data exists, back it up and verify restore/migration before changing its provider.

For AI persistence, run `services/ai/scripts/pgvector-schema.sql` using the migration role, after checking whether the existing database already has a vector extension or intelligence schema. Verify `SELECT extname, extversion FROM pg_extension WHERE extname = 'vector';`. Use the reviewed `services/ai/scripts/pgvector-runtime-grants.sql` with the AI non-owner role to grant only `USAGE` on `intelligence` and required operations on `intelligence.document_embeddings`; no general business table access. Verify real role permissions and TLS. The Python adapter is driver-independent and tested using mocks; a locked PostgreSQL driver and service wiring remain required before use.

## 2. Private R2

Use R2 through the S3-compatible API from Laravel on Render, not Workers bindings. No Worker, Wrangler, custom storage domain or browser-side R2 SDK is necessary.

1. In the Cloudflare dashboard, create an isolated synthetic-data bucket (for example `swastholink-private`). Leave public access and `r2.dev` disabled.
2. Under R2 API Tokens, create Object Read & Write credentials limited to that bucket. Store the Access Key ID and Secret Access Key in Render secret environment settings, not Git, Vercel browser variables or chat.
3. Set the exact account S3 endpoint from the dashboard, not a public URL or a bucket path. For jurisdictional buckets, use the corresponding official endpoint.

```dotenv
DOCUMENT_DISK=r2
R2_ACCESS_KEY_ID=
R2_SECRET_ACCESS_KEY=
R2_BUCKET=swastholink-private
R2_ENDPOINT=https://<account-id>.r2.cloudflarestorage.com
```

`DOCUMENT_DISK` selects the document transport; do not change the general `FILESYSTEM_DISK` to R2. Region `auto` and path-style addressing are set in code. Native AWS SDK uploads avoid unsupported ACL and object-lock headers. `IfNoneMatch: *` protects immutable keys against overwrites; `ContentMD5` verifies transport integrity and the existing SHA-256 ledger verifies returned bytes. Objects receive `Cache-Control: private, no-store`. These headers do not replace a private bucket or authorization. Existing records on the legacy `supabase` disk retain a compatibility reader; no new writes use that disk. Never relabel existing records or delete original objects without a verified migration.

After installing Laravel dependencies and configuring the isolated bucket, run from `services/api`:

```bash
php artisan storage:r2-check --confirm-synthetic
```

The command uses one randomly named synthetic text object under `smoke/`, checks write/read/byte equality/delete, and returns nonzero on failure. It never prints credentials, scans buckets or deletes existing records. An uncertain write may leave a test object; inspect only the printed smoke key in the isolated bucket before manual cleanup. This opt-in check verifies transport only, not document authorization, ingestion, retention or application upload/download routes. Run the full Laravel storage and patient-authorization tests before enabling real workflows. Browser upload/CORS and presigned URLs are not implemented by this change; keep files behind the authorized API. No actual bucket provisioning or live R2 request was performed here.

Official references: [S3 setup](https://developers.cloudflare.com/r2/get-started/s3/), [S3 compatibility](https://developers.cloudflare.com/r2/api/s3/api/), [Workers API distinction](https://developers.cloudflare.com/r2/api/workers/workers-api-reference/).

## 3. Render

Use the repository `render.yaml` and backend Dockerfiles, repository root as Docker context. It configures external PostgreSQL, `verify-full`, CA path, database sessions/cache, sync jobs, R2 and distinct service credentials. No Render PostgreSQL resource is provisioned. No shared routing credential is required; Laravel is an independently secured public HTTP origin. The Blueprint sets `APP_URL=https://swastholink.vercel.app`, `ACCOUNT_APP_URL=https://swastholink.vercel.app/account` and `CORS_ALLOWED_ORIGINS=https://swastholink.vercel.app`. Session flags are explicit: database, encrypted, Secure, HttpOnly, SameSite=Lax, path `/`, non-partitioned. Remove any old `SESSION_DOMAIN` setting in Render so cookies stay host-only. Keep the same `SESSION_COOKIE=swastholink-session` across services. `TRUSTED_PROXY_IPS` is deliberately unset; configure only verified ingress ranges and verify header sanitization before trusting client IPs. See CONFIGURATION.md. The actual application uses Laravel's web guard and CSRF middleware, not Sanctum; no new auth dependency is needed. Keep `AI_ENABLED=false` and `AI_MODE=disabled` until the real AI integration passes. Ensure APP_KEY is stable and secrets are server-only. Verify `/api/health/live`, `/api/health/ready`, and private AI `/health/ready`; health alone is not proof that R2, AI or business flows work. Provision a mail transport if verification/recovery must send real email; array mail is not a real delivery service.

## 4. Vercel native routing

Each app has its own Vercel project. Use repository runtime versions and lockfile. Set `NEXT_PUBLIC_APP_URL=https://swastholink.vercel.app` for all five production builds (this is also the hosted default). Four mounted apps have fixed base paths. Web can build before other deployments exist: optional `ACCOUNT_ORIGIN`, `PORTAL_ORIGIN`, `PROVIDER_ORIGIN`, `ADMIN_ORIGIN`, `API_ORIGIN` are omitted from routing when unset/blank in production. Set each to its actual HTTPS origin (no paths, credentials, query strings, fragments or loops), then redeploy Web. Set `API_INTERNAL_URL` in each app to the actual Laravel origin for SSR authentication. Never point previews to live data; use isolated origins. Invalid configured URLs report the variable name. Missing zones are unavailable, not redirected to guessed endpoints. Actual Vercel runtime behavior has not been verified.

### Environment checklist

| Setting                                                              | Projects           | Value                                          |
| -------------------------------------------------------------------- | ------------------ | ---------------------------------------------- |
| `NEXT_PUBLIC_APP_URL`                                                | All five           | `https://swastholink.vercel.app`               |
| `SESSION_COOKIE`                                                     | All five           | `swastholink-session`                          |
| `API_INTERNAL_URL`                                                   | Apps using SSR/API | Actual Laravel HTTPS origin                    |
| `ACCOUNT_ORIGIN`, `PORTAL_ORIGIN`, `PROVIDER_ORIGIN`, `ADMIN_ORIGIN` | Web                | Actual mounted app HTTPS origins, without path |
| `API_ORIGIN`                                                         | Web                | Actual Laravel HTTPS origin, without path      |

Enable Vercel's system environment variables so the routing code can distinguish hosted builds. Blank optional upstreams are skipped; do not use example domains as live service destinations. Rebuild Web after changes. Production promotion remains gated even when an independent build succeeds.

**Critical release gate:** test direct-origin anonymous/unauthorized requests, valid and revoked sessions, CSRF, spoofed identity/IP headers, rate limits, patient/workspace/Admin restrictions, private cache behavior, independent AI service credentials, mounted assets and redirects, SSR session-cookie forwarding and multiple Set-Cookie fields. Public health and guest auth bootstrap are intentionally reachable; protected data must never be accessible without application authorization. Do not use local environment settings in hosted services. Run the full frozen dependency installation and application/browser tests before enabling private workflows. No claim of equivalent runtime security is made until these checks pass.

## 5. Release and rollback

1. Establish an isolated database and native local tests; run locked install/build/test commands from the [development guide](DEVELOPMENT_GUIDE.md).
2. Provision Neon and R2 using account dashboards; never commit credentials. Verify migrations, storage and role restrictions.
3. Deploy Render services; keep AI disabled until model/provider and scoped ingestion/retrieval are verified.
4. Deploy mounted Vercel candidates, then Web candidate; prove routing and security before production cutover.
5. Run all [release checks](VERIFICATION_REPORT.md) with synthetic accounts, rehearse the actual demo, and retain the known working deployment/DB backup.

If any acceptance gate fails, restore the previous tested Git revision/deployment and its exact environment, and do not perform destructive schema or storage rollback. Use the unchanged input archive or prior tested Git revision for that purpose; the old orchestration files are not in this distribution. Rebuild the prior revision with its original configuration; restore only an isolated, verified snapshot if data rollback is required. No live deployment or provisioning was executed in this delivery.

## 6. CI and native deployment

Use `.github/workflows/ci.yml` (Frontend, Laravel, FastAPI) with required PR checks. CI uses an isolated disposable PostgreSQL database, not Neon credentials. Vercel/Render provide native Git deployment. Enable automatic production deployment only after direct-origin and other release checks pass. GitHub execution has not been verified in this repository revision.
