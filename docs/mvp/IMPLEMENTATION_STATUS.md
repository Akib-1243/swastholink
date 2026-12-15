# SwasthoLink — Implementation Status

**Current delivery: native-only MVP candidate, not a verified release.**

| Area          | Current evidence                                                                                                                                       | Remaining gates                                                                  |
| ------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------ | -------------------------------------------------------------------------------- |
| Repository    | 190 existing page files preserved; inventory tests pass                                                                                                | Full frontend builds and functional E2E                                          |
| Routing       | Fixed native base paths, canonical URL resolver, Web rewrites                                                                                          | Full builds, mounted assets/redirects and hosted routing                         |
| Auth          | Native Laravel web guard, CSRF and SSR cookie narrowing; explicit hosted cookie flags and CORS; opt-in trusted proxies                                 | Full Laravel and browser tests, direct-origin verification                       |
| PostgreSQL    | Neon external connection/CA guidance; `neondb` and `swastholink_api` hosted defaults; bootstrap, guarded grants and read-only SQL check prepared       | Real Neon roles, migrations and TLS                                              |
| R2            | Private S3 transport; create-only writes, private cache metadata, MD5/SHA-256 verification, replay compatibility; 19 standalone contract checks passed | Live synthetic R2 transport check, Laravel storage/retention/authorization tests |
| AI            | pgvector scoped adapter and SQL, 9 mock tests pass                                                                                                     | Locked driver, real SQL, document authorization, OCR/embeddings/model/RAG        |
| Cleanup       | Native-only archive; obsolete deployment/orchestration and shared origin credentials removed                                                           | Verify direct-origin security and complete browser integration before release    |
| Documentation | README and documentation index aligned to current MVP                                                                                                  | Keep reconciled with actual future release                                       |

The actual Laravel migrations and registered routes are a subset of the proposed business inventory; multiple document, healthcare and AI modules are scaffolds. Do not equate 190 page files with 190 working routes or 62 proposed tables with physical tables. Use only synthetic data. See [verification evidence](../development/VERIFICATION_REPORT.md) for precise results.

## Backend API progress

The MVP contract lists 190 operations. Platform (30), five HealthcareNetwork modules (20: specialties, professionals, professional credentials, healthcare organizations, healthcare facilities), HealthcareAccess (21: service catalogue, packages, discovery) the test catalogue (4), patients and patient connections (10), consent (5), patient records (4) and clinical entries (21: encounters, notes, diagnoses, allergies, observations), personal health views (5), record sharing (5), diagnostic results (4) and interoperability (18: systems, connections, FHIR import, synchronizations) are served and tested. The other 43 are not built. Build order: documents and AI; then the P1 operations. "Served operations" in [API contracts](../api/API_CONTRACTS.md) is the exact list of live endpoints.

## Native CI and database configuration

The candidate includes the final GitHub CI workflow and restricted Laravel and AI database role scripts. No developer database access integration is required. Database provisioning, GitHub workflow execution, AI runtime wiring, direct-origin application-security verification and live cloud checks remain unverified or incomplete. See [verification](../development/VERIFICATION_REPORT.md).
