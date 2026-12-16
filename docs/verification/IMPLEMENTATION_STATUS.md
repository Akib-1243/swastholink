# Product implementation and release status

## Patient profile view, 16 December 2026

`/portal/settings/profile` shows the signed-in patient's own name, date of birth and gender from `GET /api/v1/patients/{id}`. The patient ID comes from `GET /api/v1/identity/participations`, never from the URL. Laravel tests cover the owner, another patient and a signed-out visitor. A local browser check with synthetic accounts on PostgreSQL covered full and missing details, an account without a patient profile, phone width and a failed patient request.

After signing in, a visitor returns to the portal page they opened. `apps/portal/src/proxy.ts` passes the address, without its query string, to the shared layout and makes no access decision. The routing test allows this file in the portal only. Editing the profile and the health overview are not built.

## Provider workspace candidate, 16 December 2026

The provider dashboard, directory and connections, appointments and availability, clinical entries, prescriptions, diagnostic orders and results, and organization screens use the Laravel session API. See the [provider operation contracts](../api/API_CONTRACTS.md#provider-workspace-operations). These changes preserve patient self-registration and use synthetic records only. The dashboard and lists count records visible in the active workspace. Scheduling and orders are specific to the signed-in professional.

Local checks use the Laravel in-memory SQLite suite, provider component tests with simulated responses through the browser client, API client tests, static analysis and a Next.js build. Browser-to-server workflows, concurrent booking on PostgreSQL, restricted-role grants, live rewrites and direct-origin release checks remain unverified. Prescription signing, clinical verification and critical-result notifications remain separate work.

The confirmed isolated synthetic Neon project received `2026_12_16_000001_create_provider_care_tables.php` in batch 2 via a direct connection with verified TLS. A fresh connection confirmed 22 applied migrations, none pending, four new tables and 11 foreign keys. The Laravel role passed the runtime check. Catalog checks confirmed no AI table privileges on the four tables. This evidence covers the database only.

The SQLite run passed 813 tests and skipped 43. Of these, 41 are explicitly skipped placeholders. The independent-connection idempotency test and the consent history trigger test require PostgreSQL. Both passed in a separate disposable local PostgreSQL run with seven related tests (nine passes, 160 assertions). The concurrent appointment booking placeholder remains unimplemented.

Follow the [deployment guide](../development/DEPLOYMENT_GUIDE.md) for other environments. For rollback, restore the previous client and API together. If writes occurred, restore a consistent pre-change database snapshot including clinical records and audit history. Only reverse the isolated migration on an unused database after confirming that no records depend on the new tables.

## Earlier product inventory

**Unverified full product.** Source code, running deployment, real database, and external provider credentials were not supplied. The documentation establishes target scope, not a working clinical product. The following earlier evidence is preserved for engineering reconciliation, not treated as full-product coverage.

# SwasthoLink — Implementation Status

**Current delivery: full product v1.0 in development, native hosting only, not a verified release.**

| Area          | Current evidence                                                                                                                                       | Remaining gates                                                                  |
| ------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------ | -------------------------------------------------------------------------------- |
| Repository    | All 465 registered page files exist, 362 of them with only a heading; inventory tests pass                                                             | Full frontend builds and functional E2E                                          |
| Routing       | Fixed native base paths, canonical URL resolver, Web rewrites                                                                                          | Full builds, mounted assets/redirects and hosted routing                         |
| Auth          | Native Laravel web guard, CSRF and SSR cookie narrowing; explicit hosted cookie flags and CORS; opt-in trusted proxies                                 | Full Laravel and browser tests, direct-origin verification                       |
| PostgreSQL    | Neon external connection/CA guidance; `neondb` and `swastholink_api` hosted defaults; bootstrap, guarded grants and read-only SQL check prepared       | Real Neon roles, migrations and TLS                                              |
| R2            | Private S3 transport; create-only writes, private cache metadata, MD5/SHA-256 verification, replay compatibility; 19 standalone contract checks passed | Live synthetic R2 transport check, Laravel storage/retention/authorization tests |
| AI            | pgvector scoped adapter and SQL, 9 mock tests pass                                                                                                     | Locked driver, real SQL, document authorization, OCR/embeddings/model/RAG        |
| Cleanup       | Native-only archive; obsolete deployment/orchestration and shared origin credentials removed                                                           | Verify direct-origin security and complete browser integration before release    |
| Documentation | README and documentation index aligned to full product v1.0                                                                                            | Keep reconciled with actual future release                                       |

The actual Laravel migrations and registered routes are a subset of the proposed business inventory; multiple document, healthcare and AI modules are scaffolds. Do not equate 465 page files with 465 working routes or 62 proposed tables with physical tables. Use only synthetic data. See [verification evidence](SOURCE_EVIDENCE.md) for the recorded results.

## Native CI and database configuration

The candidate includes the final GitHub CI workflow and restricted Laravel and AI database role scripts. No developer database access integration is required. Database provisioning, GitHub workflow execution, AI runtime wiring, direct-origin application-security verification and live cloud checks remain unverified or incomplete. See [verification evidence](SOURCE_EVIDENCE.md).
