# SwasthoLink — Implementation Status

**Current delivery: native-only MVP candidate, not a verified release.**

| Area | Current evidence | Remaining gates |
|---|---|---|
| Repository | 190 existing page files preserved; inventory tests pass | Full frontend builds and functional E2E |
| Routing | Fixed native base paths, canonical URL resolver, Web rewrites | Real Next.js/Vercel runtime and production security cutover |
| Auth | Existing Laravel/SSR security retained | Full Laravel and browser tests, direct-origin verification |
| PostgreSQL | Neon external connection/CA guidance and runtime grant SQL; hosted TLS readiness check | Real Neon roles, migrations and TLS |
| R2 | Private disk and ACL-free transport source added | Actual R2 write/read/retention/authorization tests |
| AI | pgvector scoped adapter and SQL, 9 mock tests pass | Locked driver, real SQL, document authorization, OCR/embeddings/model/RAG |
| Cleanup | Native-only archive; obsolete deployment/orchestration files excluded, origin guard retained | Retire remaining origin guard only after equivalent security/integration tests |
| Documentation | Updated current target, no separate planning directory | Keep reconciled with actual future release |

The actual Laravel migrations and registered routes are a subset of the proposed business inventory; multiple document, healthcare and AI modules are scaffolds. Do not equate 190 page files with 190 working routes or 62 proposed tables with physical tables. Use only synthetic data. See [verification evidence](../development/VERIFICATION_REPORT.md) for precise results.
