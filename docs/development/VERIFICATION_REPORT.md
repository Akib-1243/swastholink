# SwasthoLink — Native-only MVP candidate verification

**Delivery status: infrastructure files cleaned from the candidate; production release blocked.** This is not a fully functional or deployed hackathon release. The previous source and its rollback deployment remain unchanged. This distribution removes obsolete deployment/orchestration assets as requested, not the unverified security boundary. Do not replace a known-working live deployment with this archive yet.

## Actual changes

- Removed root legacy Worker deployment, Wrangler configuration/dependency, Caddy and both Compose files, five frontend Dockerfiles, generated test result and obsolete Worker-specific routing test (preserved in prior archive). Kept backend Dockerfiles and relevant application/security tests.
- Native routing is the sole configured frontend mode. Fixed base paths for the four mounted apps, canonical public origin, Web rewrites and native local port 3000. Updated sitemap, templates and local integration test origins. Existing shared URL helper preserves compatibility. Native identity/recovery scripts now target local tools with disposable database guards; not runtime verified.
- Pruned Wrangler and only its unreachable dependency records offline, retaining every remaining resolved version and integrity value. 821 to 722 package/snapshot records. **Not regenerated/validated by pnpm**; real frozen install still required. Composer and uv locks unchanged.
- Retained prior R2 transport, Neon/TLS/grant SQL, scoped pgvector adapter and schema. PostgreSQL driver/service wiring, authorized ingestion, OCR/model embedding and RAG remain incomplete; AI remains disabled.
- Preserved `VerifyGateway`, frontend origin guards, shared security credentials, Laravel policies and CSRF. Removed the old HTTP production-readiness exception. Native external rewrites do not supply the required origin credential. **Do not disable the guard to get the demo working.** Resolve the native origin trust or verify equivalent application security in staging before removing it.
- Updated the existing README, engineering guidance, development/deployment/configuration docs, security and architecture descriptions. No separate planning directory.

## Verification (executed in this delivery)

| Check | Result |
|---|---|
| Native routing/inventory/cleanup and retained security configuration checks | 9 passed, 0 failed (Node 22 TS stripping; not a Next runtime) |
| pgvector adapter tests | 9 passed, 0 failed (mock DB, no live SQL) |
| Targeted standalone TypeScript | Passed |
| PHP syntax | 1,004 files passed |
| Python AST syntax | 200 files parsed |
| YAML/JSON | Parsed successfully; offline lock graph checked |
| Native identity/recovery JS syntax | Passed; runtime not executed |
| Page preservation | 190/190 byte-identical against supplied source |
| Existing migration, route and contract file preservation | 62/62 byte-identical against supplied source |
| pnpm frozen install | Failed: corepack download DNS EAI_AGAIN; installed Node 22 below required 24 |
| Composer install / Laravel tests | Failed: Composer missing / vendor/autoload.php missing |
| uv locked install | Failed: Python 3.14 missing |
| Full frontend lint/typecheck/build and framework unit/contract tests | Blocked by dependency/toolchain installation |
| Browser login/session/authorization/CSRF/direct-origin and recovery tests | Not executed |
| Neon TLS/migrations/pgvector SQL and R2 live access | Not verified; no live credentials |
| Actual AI workflow and full cloud deployment | Incomplete/not executed |

## Remaining release gates

1. Install required Node 24+, pinned pnpm, PHP 8.5 + Composer, Python 3.14 + uv. Run locked installs, lint, typecheck, all five builds, unit/contract tests and Laravel/FastAPI suites. Review the offline-pruned lock and regenerate using pnpm if required.
2. Start native local servers with isolated PostgreSQL and synthetic accounts. Run native stack/browser/identity/recovery/security checks. Verify all mounted assets, redirects, cookies, consent, permissions and origin behavior.
3. Configure Neon and R2 via account dashboards, verify restricted roles, TLS, migrations, private storage, download and deletion.
4. Wire a locked PostgreSQL driver and actual authorized document extraction, embeddings, model and source-grounded RAG. Test patient isolation and revocation before enabling AI.
5. Resolve production origin enforcement without weakening security; verify staging authentication and direct-origin access. Only after evidence retire the remaining custom security dependency. Deploy Vercel/Render staging, then cut over the public domain after all release gates pass.

Rollback: restore the unchanged input archive or prior tested Git revision/deployment, with its original configuration. Do not destroy existing data or objects. Retain verified backups. Never copy credentials into the repo. Synthetic data only.

## Changed-file inventory vs previous refactored input

Input files: 2816; delivered files: 2803; modified: 54; added: 0; removed: 13. Original archive SHA-256: `3a2f76471122f5e21c00171f342191848519d60fa8895ea5a8b8d189b8451982`. Refactored input SHA-256: `3f919c330954a1e818c9440f400a7c926af086d5d34f81de15a4e6f1f8d2c379`.

| Change | Path |
|---|---|
| Removed | `.dev.vars.example` |
| Removed | `Caddyfile` |
| Removed | `apps/account/Dockerfile` |
| Removed | `apps/admin/Dockerfile` |
| Removed | `apps/portal/Dockerfile` |
| Removed | `apps/provider/Dockerfile` |
| Removed | `apps/web/Dockerfile` |
| Removed | `compose.dev.yaml` |
| Removed | `compose.yaml` |
| Removed | `gateway.ts` |
| Removed | `test-results/.last-run.json` |
| Removed | `tests/integration/gateway.test.mjs` |
| Removed | `wrangler.jsonc` |
| Modified | `.dockerignore` |
| Modified | `.env.example` |
| Modified | `.gitignore` |
| Modified | `AGENTS.md` |
| Modified | `README.md` |
| Modified | `apps/account/.env.example` |
| Modified | `apps/account/next.config.ts` |
| Modified | `apps/account/src/config/env.ts` |
| Modified | `apps/account/tests/unit/gateway.test.ts` |
| Modified | `apps/admin/.env.example` |
| Modified | `apps/admin/next.config.ts` |
| Modified | `apps/admin/src/config/env.ts` |
| Modified | `apps/portal/.env.example` |
| Modified | `apps/portal/next.config.ts` |
| Modified | `apps/portal/src/config/env.ts` |
| Modified | `apps/provider/.env.example` |
| Modified | `apps/provider/next.config.ts` |
| Modified | `apps/provider/src/config/env.ts` |
| Modified | `apps/web/.env.example` |
| Modified | `apps/web/next.config.ts` |
| Modified | `apps/web/src/app/sitemap.ts` |
| Modified | `apps/web/src/config/env.ts` |
| Modified | `docs/README.md` |
| Modified | `docs/api/MVP_ROUTES.md` |
| Modified | `docs/api/PROJECT_ALL_ROUTES.md` |
| Modified | `docs/architecture/ARCHITECTURE_DECISIONS.md` |
| Modified | `docs/architecture/MVP_STRUCTURE.md` |
| Modified | `docs/development/CONFIGURATION.md` |
| Modified | `docs/development/DEPLOYMENT_GUIDE.md` |
| Modified | `docs/development/DEVELOPMENT_GUIDE.md` |
| Modified | `docs/development/DEVELOPMENT_ROADMAP.md` |
| Modified | `docs/development/VERIFICATION_REPORT.md` |
| Modified | `docs/mvp/IMPLEMENTATION_STATUS.md` |
| Modified | `docs/mvp/MVP_DEMO_GUIDE.md` |
| Modified | `docs/product/MVP_SCOPE.md` |
| Modified | `docs/security/SECURITY_PRIVACY.md` |
| Modified | `package.json` |
| Modified | `packages/auth/src/redirects/application-url.ts` |
| Modified | `pnpm-lock.yaml` |
| Modified | `pnpm-workspace.yaml` |
| Modified | `services/api/app/Http/Controllers/HealthCheckController.php` |
| Modified | `system-design/BACKUP_DISASTER_RECOVERY.md` |
| Modified | `system-design/DATABASE_ARCHITECTURE.md` |
| Modified | `system-design/LOW_LEVEL_DESIGN.md` |
| Modified | `system-design/SCALABILITY_ARCHITECTURE.md` |
| Modified | `system-design/SECURITY_ARCHITECTURE.md` |
| Modified | `system-design/SYSTEM_DESIGN.md` |
| Modified | `system-design/SYSTEM_DESIGN_DECISIONS.md` |
| Modified | `tests/e2e/account.spec.ts` |
| Modified | `tests/e2e/stack.test.mjs` |
| Modified | `tests/integration/identity-platform.mjs` |
| Modified | `tests/integration/native-routing.test.mjs` |
| Modified | `tests/integration/recovery.mjs` |
| Modified | `tests/integration/warm-reads.mjs` |
