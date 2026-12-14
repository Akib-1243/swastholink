# SwasthoLink — Deployment Guide

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

**Scope guard:** This guideline elaborates the supplied [master documentation](../../README.md). It does not authorize changes to existing routes, features, schemas or architecture. Unresolved choices require explicit reconciliation.

## Local development and acceptance testing

Inspect Dockerfiles, compose.yaml, root env templates and lockfiles. Set fresh APP_KEY and POSTGRES_PASSWORD; configure private AI token and probe token; no real data. Use isolated environment. Commands are proposed and not executed here:

```sh
pnpm install --frozen-lockfile
composer --working-dir=services/api install
uv sync --project services/ai --extra dev --locked
docker compose config --quiet
docker compose build
docker compose up -d
docker compose ps
docker compose exec api php artisan route:list --path=api
docker compose exec api php artisan migrate:status
curl --fail http://localhost:8000/api/health
```

If uv.lock missing or dependency resolution fails, fix intentionally; never claim successful build. Verify migration job before serving requests. Seed approved synthetic fixtures only after implementation. AI and database not publicly exposed. No dedicated demo flag or public demo endpoint is deployed.

## Release checklist

CI installs pinned dependencies; lint/typecheck/test all layers; build images; scan dependencies/images; deploy immutable image revision; backup database, review migrations and rollback compatibility; run health and smoke tests; enable TLS, secure cookies, exact CORS, secret injection, rate limits and private network; monitor request IDs, error rates and queues without PHI. Publish no sensitive logs. Roll back application only if schema compatible; otherwise approved forward fix/restore procedure. Test restore and incident response before real data. Hosting provider, DNS ownership and production SLO are not verified. No real deployment authorized by this guide.

## Application of this guideline

The command block is an unexecuted example. Run only against an explicitly authorized environment after confirming actual service names, dependency locks and paths. A documentation revision does not authorize deployment.

## D16 — approved Hackathon hosting target

Canonical public origin: **https://app.swastholink.workers.dev**. The account namespace `swastholink.workers.dev` was shown configured in the user's dashboard; Worker `app` deployment is not verified. No DuckDNS or paid domain required for this plan.

| Mount                       | Destination | Hosting                       |
| --------------------------- | ----------- | ----------------------------- |
| `/`                         | Web         | Vercel                        |
| `/account` and descendants  | Account     | Vercel                        |
| `/portal` and descendants   | Portal      | Vercel                        |
| `/provider` and descendants | Provider    | Vercel                        |
| `/admin` and descendants    | Admin       | Vercel                        |
| `/api` and descendants      | Laravel     | Render                        |
| No browser mount            | FastAPI     | Render, service-authenticated |

One Worker, five Vercel projects, two Render services, one Supabase project (PostgreSQL + private storage), one GitHub repository. Eight app/service/gateway deployments; supporting infrastructure not additional product services. Conditional $0 infrastructure target, not guaranteed: verify account eligibility, quotas, commercial-use terms, cold starts and AI costs before deploy. Render free services may need a public service URL rather than private networking; enforce service credentials and no browser route. No real healthcare data.

### Gateway rules and route preservation

Match exact mount or slash-delimited descendants, route API first, root fallback to Web. Use fixed configured HTTPS upstreams; never accept client-supplied target URLs. Preserve method, query, body, original API prefixes, status, multiple Set-Cookie headers; normalize trusted forwarding headers and strip spoofed gateway/service credentials before injecting server secrets. Protect direct origins (including frontend SSR and API) with verified origin authentication; do not rely on hidden URLs or CORS. Do not forward secrets to external redirects; rewrite only known internal redirects to canonical origin. Preserve error and streaming semantics; no shared cache for protected HTML/API, cookies or AI. Cache only approved public assets. Verify Next asset, image, server-action and prefetch URLs per app; use basePath only when existing routes do not already include mount, otherwise compatible routing. Never introduce `/portal/portal` or rename existing registered routes. Test route manifest and every affected mount; if incompatible, stop and report. Existing `/api/*` routes including health are preserved. No additional public endpoints. Worker configuration belongs in existing root configuration conventions, not new infrastructure/scripts folders.

### Deployment order and proof of concept

1. Audit source, route manifests, dependencies and session contracts; pin compatible versions.
2. Create GitHub repository and local Compose baseline; verify synthetic workflows.
3. Create Supabase project, private storage, verified TLS connection/pooler; run approved migrations once using controlled job.
4. Deploy Laravel Render service and Account Vercel app; configure canonical URLs, secrets and origin protection.
5. Create Worker `app`; connect fixed Account/API upstreams; validate cookies, CSRF, redirects and direct-origin rejection.
6. Deploy a second app (Portal) and prove shared session, logout and revocation across apps before other mounts.
7. Deploy Web, Provider, Admin, then FastAPI; verify all assets, routes and failure isolation.
8. Run CI, contract, E2E, security and recovery gates; prepare isolated acceptance tests and tested local fallback.

Local equivalent: reverse proxy at localhost:8080, candidate ports Web 3000, Account 3001, Portal 3002, Provider 3003, Admin 3004, Laravel 8000, FastAPI 8001, PostgreSQL 5432 internal. Preserve actual Compose service names and ports if different. No migration at replica startup; release exact tested revision, backward-compatible schema, backup before migration and smoke test after. No deployment performed by this documentation update.

## F02/F03/F10 — executable deployment gates (not executed)

Before deployment, inventory all actual mounts, Next build manifests, asset namespaces and upstream redirects. A mount matches its exact path or a slash-delimited descendant; `/portal-other` is not `/portal`. Test root, nested paths, query strings, methods and bodies, unknown routes, Next static/image assets, prefetch/server actions, API health and existing API paths. Preserve original paths with exactly one mount prefix; do not guess whether prefix stripping or basePath is needed. Any incompatible path is a blocker, not permission to rename it.

Use fixed HTTPS upstream configuration. Strip incoming gateway credentials and untrusted forwarding headers, inject only server-owned credentials, and authenticate direct server callers independently. Preserve separate Set-Cookie fields and canonical internal redirects without forwarding secrets to external destinations. Verify rejection of missing/incorrect origin credentials at protected Vercel and Render origins, including SSR/API calls; explicitly constrain any existing public health exception to minimal non-sensitive output. CORS is not origin authentication. No shared cache for protected content. Do not expose FastAPI through the browser gateway.

Provider sequence: confirm actual account eligibility and available quotas first; create Supabase project and private bucket; verify TLS/pool and controlled migration; deploy Laravel; deploy Account and Worker `app`; test login and Portal cross-app flow; deploy remaining frontends and protected FastAPI; smoke-test exact deployed revision. Record provider settings, revision, observed limits, cold/warm timings and failure recovery. No keepalive workaround or paid activation without approval. If any cloud dependency is blocked, use tested local Compose fallback and label it clearly. No invented CLI deployment commands or success claims.
