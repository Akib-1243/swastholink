# SwasthoLink — Deployment Guide

**Target architecture; production cutover is blocked.** See [verification evidence](VERIFICATION_REPORT.md). The current native rewrite candidate does not replace legacy origin credential injection. Do not disable gateway checks or point the live public domain at unverified upstreams.

## Target resources

| Platform | Resource |
|---|---|
| GitHub | One monorepo |
| Vercel | Five projects from apps/web, apps/account, apps/portal, apps/provider, apps/admin |
| Render | Existing Laravel and FastAPI Docker services using render.yaml |
| Neon | One external PostgreSQL database with separate migration/runtime and AI roles, pgvector |
| Cloudflare R2 | One private bucket, scoped server-only credentials |

Canonical browser origin: `https://swastholink.vercel.app`. Web `/`; Account `/account`; Portal `/portal`; Provider `/provider`; Admin `/admin`. Laravel retains `/api/*`, including `/api/v1`; FastAPI is not browser-routed. A separate gateway service is not part of the target. Free-first is conditional on account eligibility, quotas, cold starts, storage and model-provider costs. Use synthetic data only. Check actual provider terms: [Vercel](https://vercel.com/docs/plans), [Render](https://render.com/docs/free), [Neon](https://neon.com/pricing), [R2](https://developers.cloudflare.com/r2/pricing/).

## 1. Neon and restricted database access

The supplied Neon console shows branch `production` (default), compute `Primary`, database `neondb` and owner `neondb_owner`. Use that branch only if it is an isolated synthetic hackathon project. The branch name is not a connection parameter: choose it in the Connect dialog and copy its **direct** endpoint hostname (pooling off initially). Idle compute is expected; reconnect on wakeup. Do not create a second database merely to match the local default name.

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

Use the repository `render.yaml` and backend Dockerfiles, repository root as Docker context. It configures external PostgreSQL, `verify-full`, CA path, database sessions/cache, sync jobs, R2 and distinct service credentials. No Render PostgreSQL resource is provisioned. The existing `REQUIRE_GATEWAY=true` and secret remain mandatory for safe rollout. Keep `AI_ENABLED=false` and `AI_MODE=disabled` until the real AI integration passes. Ensure APP_KEY is stable and secrets are server-only. Verify `/api/health/live`, `/api/health/ready`, and private AI `/health/ready`; health alone is not proof that R2, AI or business flows work. Provision a mail transport if verification/recovery must send real email; array mail is not a real delivery service.

## 4. Vercel native routing candidate

Each app has its own Vercel project. Use actual repository runtime versions and workspace lockfile. Set `NEXT_PUBLIC_APP_URL=https://swastholink.vercel.app` for all five candidate builds. Native routing is the sole configured mode. Four mounted apps choose fixed base paths. Web requires `ACCOUNT_ORIGIN`, `PORTAL_ORIGIN`, `PROVIDER_ORIGIN`, `ADMIN_ORIGIN`, `API_ORIGIN` with actual upstream HTTPS origins (no paths, credentials, query strings, fragments or loops); `API_INTERNAL_URL` is server-side only. Build-time public settings require rebuild. The native rewrite code preserves mounted path and `/api` prefix; actual Vercel route behavior has not been verified.

**Critical release gate:** existing origin authentication uses a trusted secret injected by the Worker, and Laravel forces it in production. Ordinary external rewrites do not establish that security contract. Native routing currently works as an intended local-development configuration, not a proven secure hosted replacement. Prove a supported trusted forwarding solution or equivalent direct-origin authorization in isolated staging. Do not set `APP_ENV=local`, remove `VerifyGateway`, or set cloud gateway checks false to make production work. Preserve existing deployment until tested. Confirm query, body, methods, separate Set-Cookie headers, redirects, server actions, static/image/manifest paths, full-document cross-app navigation and private caching. Deny direct upstream bypass, spoofed headers, invalid CSRF, missing/revoked sessions, unauthorized patient/workspace access and Admin access. The old deployment/orchestration files have been excluded from this native-only candidate. This is not evidence that their production role has been replaced. Only after successful staging security tests retire the origin gate and finalize the release. Verify the offline-pruned pnpm lock using a real frozen installation.

## 5. Release and rollback

1. Establish an isolated database and native local tests; run locked install/build/test commands from the [development guide](DEVELOPMENT_GUIDE.md).
2. Provision Neon and R2 using account dashboards; never commit credentials. Verify migrations, storage and role restrictions.
3. Deploy Render services; keep AI disabled until model/provider and scoped ingestion/retrieval are verified.
4. Deploy mounted Vercel candidates, then Web candidate; prove routing and security before production cutover.
5. Run all [release checks](VERIFICATION_REPORT.md) with synthetic accounts, rehearse the actual demo, and retain the known working deployment/DB backup.

If any acceptance gate fails, retain the existing Worker-based deployment and its exact environment, restore the previous tested Git revision/deployment, and do not perform destructive schema or storage rollback. Use the unchanged input archive or prior tested Git revision for that purpose; the old orchestration files are not in this distribution. Rebuild the prior revision with its original configuration; restore only an isolated, verified snapshot if data rollback is required. No live deployment or provisioning was executed in this delivery.

## 6. CI and native deployment

Use `.github/workflows/ci.yml` (Frontend, Laravel, FastAPI) with required PR checks. CI uses an isolated disposable PostgreSQL database, not Neon credentials. Vercel/Render provide native Git deployment. Enable automatic production deployment only after the existing production-origin gate and other release checks pass. The workflow has not been executed on GitHub in this delivery.
