# Full intelligence architecture

All 17 features and 18 private operations are in scope. Laravel authorizes each request and supplies minimal context; FastAPI returns validated results; Laravel rechecks disclosure before delivery. No direct browser calls, independent clinical writes or autonomous diagnosis/prescribing.

| Feature                  | Responsibility                                                        |
| ------------------------ | --------------------------------------------------------------------- |
| assistant                | Source-linked answers and report explanation                          |
| agents                   | Bounded agent orchestration with approved tools and human checkpoints |
| clinical_intelligence    | Draft clinical summaries for clinician review                         |
| operational_intelligence | Authorized operational summaries                                      |
| population_health        | Approved aggregate insights with disclosure controls                  |
| knowledge                | Curated knowledge lookup and provenance                               |
| retrieval                | Consent-filtered retrieval                                            |
| embeddings               | Scoped, versioned embedding generation                                |
| documents                | Authorized document analysis                                          |
| summarization            | Source-grounded summaries                                             |
| extraction               | Typed extraction for review                                           |
| classification           | Reviewed categorization with uncertainty                              |
| recommendations          | Assistive suggestions, no autonomous clinical action                  |
| workflows                | Bounded approved task workflows                                       |
| executions               | Scoped execution status                                               |
| safety                   | Input/output and disclosure checks                                    |
| evaluation               | Quality, safety and regression evaluation                             |

## Typed envelope

Input: request_id, purpose, task, sources[{source_id, content}], question, bounded options; source IDs validated by Laravel. Output: request_id, status, mode (live model or isolated test fixture), output, source_refs[], warnings[], model identifier if known. Source refs must belong to input set. Never fabricate evidence. Enforce max input/output, bounded concurrency, timeout, retry budget, redaction and structured errors. Use private health endpoints `/health/live` (proposed) and `/health/ready` (existing deployment target); reconcile the historical `/v1/health` reference before release; all other target paths in route registry. No raw prompts or secrets in logs.

## Evaluation

Synthetic cases for faithful report explanation, unknown/missing data, contradiction, injection, unauthorized sources, invalid JSON, unavailable model, timeout and unsafe clinical recommendation. Reject unsupported citations and record limitations. Human review for clinical use; optional future vector retrieval must be tenant/consent filtered before retrieval and display. The full registry is required; every feature requires task-specific validation.

## D06 runtime guidelines

FastAPI/Uvicorn, Pydantic and HTTPX with uv locks; no direct arbitrary business DB or storage credential access; target restricted AI-only pgvector schema. Minimal authorized input, validate source references against supplied set, treat documents as untrusted, recheck disclosure in Laravel. Initial deadline candidates: provider 15s, FastAPI 20s, Laravel 25s, browser 30s; concurrency 2 per instance with overall budget as needed. No unbounded queues/retries, no new vector DB or agent framework. Clearly label deterministic synthetic fallback and never invent a clinical result; core healthcare workflows survive AI outage. Verify model availability and usage terms before enabling external calls. Keep all 17 feature and 18 operation inventories intact.

## F09 — model/provider selection gate

Gemini remains the candidate, not a pinned or verified model. Record exact available model ID, SDK resolved version, terms for synthetic use, quota, input/output limits, timeout, actual cost exposure and structured output test before enabling live calls. If unavailable, use only the existing explicitly labelled deterministic synthetic fallback; never present it as a live model response. Preserve all existing AI operations and response contracts; reconcile mode and error fields before changing any contract. Verify source grounding, invalid output, timeout, provider failure, unauthorized context and Laravel disclosure recheck after revocation. No real healthcare data, autonomous writes or browser model key.

## Historical pgvector implementation status

`services/ai/app/integrations/vector_store/pgvector.py` now implements a bounded DB-API adapter for parameterized chunk upserts, exact cosine retrieval filtered by authorized patient/document-version/model/dimension scope before ranking, and scoped deletion. `services/ai/scripts/pgvector-schema.sql` is an explicit migration-owner SQL script for the isolated `intelligence` schema in Neon. Nine mock-connection tests pass; neither the SQL nor a live database connection has been verified. No PostgreSQL driver exists in the current lock, and production AI remains disabled. Existing FastAPI routes expose health and explicitly local/testing synthetic evaluation only; business document/AI endpoints and clinical authorization models are not implemented. No OCR, live embeddings, RAG response generation, consent revocation wiring or source disclosure integration is claimed. A locked driver, authorized ingestion/retrieval contract, model adapter and full synthetic end-to-end verification are mandatory before enabling.

## Live activation

Production model provider, exact model ID, agreements, data handling, permitted purpose, retention, evaluation, quotas and operating costs must be approved before PHI is sent. Test fallback is confined to isolated environments; live outages return explicit unavailable status, never fabricated clinical output. Agent execution cannot gain authority beyond the initiating context.
