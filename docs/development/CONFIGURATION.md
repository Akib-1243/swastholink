# SwasthoLink — Configuration

Use the repository templates. Never commit real `.env` files, tokens, database URLs or credentials. This table describes the native candidate and existing compatibility configuration; see [deployment gates](DEPLOYMENT_GUIDE.md).

## Frontends

| Variable | Scope / meaning |
|---|---|
| `NEXT_PUBLIC_APP_URL` | Same root public origin in all apps (`http://localhost:3000` locally). |
| `ACCOUNT_ORIGIN`, `PORTAL_ORIGIN`, `PROVIDER_ORIGIN`, `ADMIN_ORIGIN`, `API_ORIGIN` | Web build only; fixed trusted origins without paths, actual local ports 3001–3004/8000 or actual HTTPS cloud endpoints. |
| `API_INTERNAL_URL` | Server-side API origin; no `/api/v1` suffix. |
| `REQUIRE_GATEWAY`, `GATEWAY_SHARED_SECRET`, `SESSION_COOKIE` | Existing server-only origin verification and SSR integration. Local native development uses false; hosted protections remain mandatory pending tests. |

The app configurations now read only the single public URL. The shared resolver retains compatibility for existing internal callers. Native builds derive mounts automatically. Browser SDK already appends `/api/v1`; its base is the origin. No secrets in `NEXT_PUBLIC_*` or public build output. Set and validate build environment before deployment. Production HTTPS requirements remain in the existing SDK. `pnpm dev` is the intended native local mode; do not assume an HTTP production build is supported.

## Laravel

Use actual `services/api/.env.example` and `render.yaml`. `APP_URL` is the public origin, `ACCOUNT_APP_URL` includes `/account`; `APP_KEY` must remain stable within an environment. `APP_DEBUG=false` hosted. `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`; hosted `DB_SSLMODE=verify-full`, `DB_SSLROOTCERT=/etc/ssl/certs/ca-certificates.crt` in the backend image. Do not set a conflicting `DB_URL`. Use controlled direct migration connection and restricted runtime role. `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`, `SESSION_ENCRYPT=true`, `SESSION_COOKIE=swastholink-session`, `SESSION_PATH=/`, `SESSION_DOMAIN` unset/null, `SESSION_SECURE_COOKIE=true` hosted, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax`. `CORS_ALLOWED_ORIGINS` exact canonical origin. Local HTTP uses secure-cookie false only in local env. Preserve CSRF, policy and request guards.

`DOCUMENT_DISK=local` for development or `r2` hosted; `R2_ACCESS_KEY_ID`, `R2_SECRET_ACCESS_KEY`, `R2_BUCKET`, `R2_ENDPOINT` server-only, `auto` region. Keep `FILESYSTEM_DISK=local`; `DOCUMENT_DISK` alone selects private document storage. R2 uses an account S3 HTTPS endpoint, fixed region `auto`, no public bucket URL or Worker. Legacy AWS credentials remain necessary only for existing legacy-disk records. New document writes accept `local` or `r2` only. See the deployment guide for the opt-in synthetic transport check. `MAIL_MAILER=log` local, array in current Render Blueprint; configure actual mail if required. `AI_SERVICE_URL`, `AI_SERVICE_TOKEN`, `AI_HEALTH_PROBE_TOKEN` remain distinct server-only settings; `AI_ENABLED=false` until verified. `ALLOW_ISOLATED_TESTS=true` only in a disposable test environment. Root `.env.example` is informational; copy the per-app and per-service templates.

For the supplied Neon branch use the direct endpoint for `production` / `Primary`, database `neondb` and runtime role `swastholink_api`. `neondb_owner` is migration-only. Render supplies the database and runtime role defaults; actual endpoint and runtime password are required secrets. See [Neon setup steps](DEPLOYMENT_GUIDE.md#1-neon-and-restricted-database-access). Do not add a branch variable: the endpoint identifies the branch. Local database defaults and isolated CI are unchanged.

## FastAPI

Current `AI_ENV`, `AI_MODE`, `AI_SERVICE_TOKEN`, timeouts, concurrency and `RELEASE_SHA` follow the actual Settings model. Production AI remains disabled. Do not add misleading active database or model env variables before a locked driver and actual model adapter are wired. The pgvector adapter accepts a DB-API connection, not a public request; a separate least-privilege role, verified TLS connection and explicit document-version authorization are required. See [AI architecture](../integrations/AI_ARCHITECTURE.md).

## Native testing

`TEST_ORIGIN` defaults to `http://localhost:3000` and only that local origin is accepted for synthetic registrations. Start all native servers with local isolated database `swastholink_test`, local Mailpit for identity, and set `ALLOW_ISOLATED_TESTS=true` only in the isolated environment. The recovery script needs local PostgreSQL CLI tools and explicit `PGUSER`, `PGDATABASE=swastholink_test`, `PGHOST=127.0.0.1`. Native identity/recovery adaptations are unverified. Do not execute against live patients or production databases.
