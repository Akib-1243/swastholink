# SwasthoLink — AI Architecture

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

**Scope guard:** This guideline elaborates the supplied [master documentation](../../README.md). It does not authorize changes to existing routes, features, schemas or architecture. Unresolved choices require explicit reconciliation.

## Eight MVP features

| Feature               | Responsibility                  | Deliverable                     |
| --------------------- | ------------------------------- | ------------------------------- |
| assistant             | Q&A/report explanation          | Source-linked explanation       |
| clinical_intelligence | Clinician summary               | Draft for review, optional      |
| documents             | Document analysis orchestration | Authorized input only           |
| extraction            | Structured extraction           | Validated draft fields          |
| summarization         | Authorized record summary       | Source references               |
| retrieval             | Restricted context selection    | No unrestricted database access |
| safety                | Input/output checks             | Block unsafe/untrusted tasks    |
| evaluation            | Synthetic quality fixtures      | Grounding and failure tests     |

## Request path

Portal/Provider -> Laravel Assistance -> authorize patient and selected source IDs -> minimize context -> private FastAPI service token -> task schema -> safety -> model adapter or labelled deterministic demo -> output validation -> Laravel rechecks access -> return response and audit metadata. No direct browser AI. No autonomous diagnosis/prescription, clinical writes, or authority decisions. Prompt text from records is untrusted data. No real patient data sent to external models in MVP. Gemini is the approved candidate provider, exact model identifier, SDK compatibility, quota and cost remain unverified; no hard-coded claims of available models.

## Proposed typed envelope

Input: request_id, purpose, task, sources[{source_id, content}], question, bounded options; source IDs validated by Laravel. Output: request_id, status, mode (model/demo), output, source_refs[], warnings[], model identifier if known. Source refs must belong to input set. Never fabricate evidence. Enforce max input/output, bounded concurrency, timeout, retry budget, redaction and structured errors. Use private health endpoint /v1/health; all other target paths in route registry. No raw prompts or secrets in logs.

## Evaluation

Synthetic cases for faithful report explanation, unknown/missing data, contradiction, injection, unauthorized sources, invalid JSON, unavailable model, timeout and unsafe clinical recommendation. Reject unsupported citations and record limitations. Human review for clinical use; optional future vector retrieval must be tenant/consent filtered before retrieval and display. Full 17-feature registry is deferred expansion, not a promise.

## D06 runtime guidelines

FastAPI/Uvicorn, Pydantic and HTTPX with uv locks; no direct arbitrary business DB or storage credential access; target restricted AI-only pgvector schema. Minimal authorized input, validate source references against supplied set, treat documents as untrusted, recheck disclosure in Laravel. Initial deadline candidates: provider 15s, FastAPI 20s, Laravel 25s, browser 30s; concurrency 2 per instance with overall budget as needed. No unbounded queues/retries, no new vector DB or agent framework. Clearly label deterministic synthetic fallback and never invent a clinical result; core healthcare workflows survive AI outage. Verify model availability and usage terms before enabling external calls. Keep all eight feature and nine operation inventories intact.

## F09 — model/provider selection gate

Gemini remains the candidate, not a pinned or verified model. Record exact available model ID, SDK resolved version, terms for synthetic use, quota, input/output limits, timeout, actual cost exposure and structured output test before enabling live calls. If unavailable, use only the existing explicitly labelled deterministic synthetic fallback; never present it as a live model response. Preserve all existing AI operations and response contracts; reconcile mode and error fields before changing any contract. Verify source grounding, invalid output, timeout, provider failure, unauthorized context and Laravel disclosure recheck after revocation. No real healthcare data, autonomous writes or browser model key.

## pgvector implementation status

`services/ai/app/integrations/vector_store/pgvector.py` now implements a bounded DB-API adapter for parameterized chunk upserts, exact cosine retrieval filtered by authorized patient/document-version/model/dimension scope before ranking, and scoped deletion. `services/ai/scripts/pgvector-schema.sql` is an explicit migration-owner SQL script for the isolated `intelligence` schema in Neon. Nine mock-connection tests pass; neither the SQL nor a live database connection has been verified. No PostgreSQL driver exists in the current lock, and production AI remains disabled. Existing FastAPI routes expose health and explicitly local/testing synthetic evaluation only; business document/AI endpoints and clinical authorization models are not implemented. No OCR, live embeddings, RAG response generation, consent revocation wiring or source disclosure integration is claimed. A locked driver, authorized ingestion/retrieval contract, model adapter and full synthetic end-to-end verification are mandatory before enabling.
