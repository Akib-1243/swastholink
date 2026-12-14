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

Create an isolated Neon project. Use a direct connection for controlled migrations and `verify-full` TLS with a trusted CA bundle. Use real provider-issued hosts and a separate non-owner role for Laravel HTTP. Do not run migrations automatically from each HTTP instance. The repository's existing business migrations must be applied once by a migration owner; then apply `services/api/database/runtime-grants.sql` with the reviewed runtime role. Review existing membership and table restrictions; a grant script does not remove inherited elevated privileges or prove least privilege. Test actual restrictions. Set the runtime connection in Render, not the owner credential. Rotate credentials if exposed. If existing data exists, back it up and verify restore/migration before changing its provider.

For AI persistence, run `services/ai/scripts/pgvector-schema.sql` using the migration role, after checking whether the existing database already has a vector extension or intelligence schema. Verify `SELECT extname, extversion FROM pg_extension WHERE extname = 'vector';`. Grant the AI non-owner role only `USAGE` on `intelligence` and required operations on `intelligence.document_embeddings`; no general business table access. Verify real role permissions and TLS. The Python adapter is driver-independent and tested using mocks; a locked PostgreSQL driver and service wiring remain required before use.

## 2. Private R2

Create a private bucket with public access disabled and a token limited to that bucket. Set `DOCUMENT_DISK=r2`, `R2_ACCESS_KEY_ID`, `R2_SECRET_ACCESS_KEY`, `R2_BUCKET`, `R2_ENDPOINT` (account HTTPS endpoint). Region `auto` is configured in code. The new transport uses the existing AWS SDK without unsupported ACL headers; version checksums and ledger identifiers are retained. Do not expose R2 credentials or public URLs. Existing records containing the legacy `supabase` disk still use that compatibility reader; supply old `AWS_*` credentials only when required to read/migrate those records. Do not relabel existing rows or delete old objects until verified. Test immutable write/replay, retrieval, integrity, private access and retention before enabling documents.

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
