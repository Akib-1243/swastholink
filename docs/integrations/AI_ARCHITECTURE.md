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

### Offline document OCR evaluation

The candidate is Tesseract.js 6.0.1 with the English and Bangla integer LSTM weights from the 1.0.0 language packs. The benchmark runs in a local Node worker. Chromium renders fictional fixtures with networking disabled. The OCR worker loads installed local weights. There is no per-request provider fee. CPU and artifact storage are local costs, and no document data is transmitted. This evaluation provides no approval to process real patient data in any location. [Local installation guide](https://github.com/naptha/tesseract.js/blob/v6.0.1/docs/local-installation.md)

The acceptance mark for this small benchmark was at most 5% Unicode character error after normalizing whitespace, an exact example-value line on every nonblank fixture, and empty output for the blank image. The missing-value fixture requires the empty value to stay empty. The instruction fixture requires preserving the original value while treating the instruction as literal document text. [Synthetic benchmark](../../services/ai/evaluations/regression/document_ocr.mjs)

| Fixture                     | Character error | Exact value or expected blank | Local inference |
| --------------------------- | --------------- | ----------------------------- | --------------- |
| English print               | 0%              | Pass                          | 288 ms          |
| Bangla print                | 0%              | Pass                          | 236 ms          |
| Mixed language              | 0%              | Pass                          | 248 ms          |
| Missing value               | 0%              | Pass                          | 213 ms          |
| Low-contrast decimal        | 0%              | Pass                          | 192 ms          |
| Instruction in the document | 0%              | Pass                          | 366 ms          |
| Blank image                 | 0%              | Pass                          | 38 ms           |

There were no failures against the benchmark. The fixtures are rendered PNGs. Real camera photos, PDF rendering, handwriting and structured field extraction still need verification. The recorded timings exclude worker initialization and apply only to the local test machine.

English compressed weight SHA-256 `45b4cb346724ac1774f1c36f42f182b887bcdb28ebe63e6fff90ac41f3fcff91`. Bangla compressed weight SHA-256 `a7c1fd170b796d6b8d01b401d4bfcc54409f47b313a200e9e3756ce20d742725`.

To rerun, use a disposable directory with an npm lockfile for `tesseract.js@6.0.1`, `@tesseract.js-data/eng@1.0.0` and `@tesseract.js-data/ben@1.0.0`. Install from that lock with `npm ci`. Use the repository's pinned Playwright Chromium, set `SWASTHOLINK_OCR_TOOLS` to the absolute disposable directory path, set `AI_ENV=testing` and `AI_MODE=disabled`, then run `node services/ai/evaluations/regression/document_ocr.mjs`. The benchmark exits with a nonzero status when a fixture misses the acceptance mark.

The owner approved the synthetic PNG and JPEG scope with patients reviewing their own uploads, and deployed AI disabled. A mounted mobile browser verified Laravel authorization, the real local OCR worker, the original image preview and a persistent human correction with a synthetic PNG seeded as clean. A separate local run with signed ClamAV 1.5.5 marked a benign synthetic image clean. Keep `AI_MODE=disabled` and Laravel's `AI_ENABLED=false`. The local synthetic adapter requires local/testing environments, the loopback AI endpoint, separate service authentication, installed pinned weights, and an explicit SHA-256 allowlist shared by Laravel and FastAPI. This adapter makes no changes to clinical records.

## Live activation

Production model provider, exact model ID, agreements, data handling, permitted purpose, retention, evaluation, quotas and operating costs must be approved before PHI is sent. Test fallback is confined to isolated environments; live outages return explicit unavailable status, never fabricated clinical output. Agent execution cannot gain authority beyond the initiating context.

## Provider evaluation status, 16 December 2026

The [standalone evaluation command](../../services/ai/README.md#offline-verification-of-the-gemini-evaluation-path) checks supported answers, missing information, conflicting evidence, instructions in source text and refusal of a prescribing decision. The Gemini adapter is isolated from the application. Local tests passed 84 cases and 7 subtests using mocks for external HTTP. No external model was tested or approved. The provider, model ID, data handling terms, cost limit and business access rules remain pending. No change to deployed AI or the enabled operation count.

## Status update, 20 December 2026 (local modules)

The scaffold modules behind the 17 features were replaced with bounded local
implementations and real tests: retrieval context assembly (source filter, redaction,
word budget), versioned knowledge ingestion, provenance records, assistant conversation
and memory, prompt rendering, deterministic clinical draft summarisation with validation
and reference-only escalation, evaluation metrics, scoring and regression, provider
capability/failure/fallback types, an unregistered OpenAI-compatible adapter, prompt
templates, a bounded TTL cache, business API client, object-key validation, an
in-process queue and worker helpers, and API-layer types.

What has not changed: the mounted surface is still the health probes plus the 18
synthetic-mode operations in services/ai/app/api/v1/scenarios.py; AI_ENABLED=false and
AI_MODE=disabled remain the defaults; no live model, vector database or clinical write
is enabled or approved. Laravel invokes the tasks through SyntheticRunner::PATHS, which
already covers all 17 tasks plus evaluation. Test suite: 205 passed (previously 150).

## Laravel Intelligence module, 20 December 2026

The Laravel side of the AI feature now has real module code behind the routes that
already existed. Every `PLANNED:` placeholder in `app/Modules/Intelligence` and
`app/Modules/Governance/AIGovernance` (70 files), and every `Planned scaffold; not
implemented.` file in `Intelligence/Assistance` (18 files), was replaced:

- AI governance: `AiGovernanceReview` model, query, request, resource, create action and controller.
- AI settings, usage, feedback and review: models, policies, queries, requests, resources and actions for `ai_settings`, `ai_usage_events`, `ai_feedback` and `ai_reviews`.
- Assistance: bounded DTOs, enums, exceptions, events, models (`ai_requests`, `ai_outputs`, `ai_reviews`, `ai_feedback`, `ai_request_sources`, `ai_usage_events`), policies, requests, resources, services (`IntelligenceService` over the `IntelligenceGateway` binding, `IntelligenceReviewService`, authorization, provenance and usage services), actions (submit, cancel, review, approve, reject, escalate, feedback), jobs, listeners and controllers.
- Conversations, assisted tasks, assisted workflows and knowledge access: create actions and requests; synthetic `ai_workflows` model.
- Two skipped placeholder tests (`IntelligenceAuthorizationTest`, `HumanReviewEnforcementTest`) were replaced with real tests and `IntelligenceModuleTest` was added.
- The migrations `2026_12_20_0008_align_existing_tables_with_design` and `2026_12_19_000014_add_encounter_link_to_prescriptions` now skip foreign-key/index-bound column drops on SQLite so `DatabaseMigrations` teardown succeeds.

No route was added or changed; the 1,159 served operations stay as they were.
`AI_ENABLED=false` remains the default and no live model or clinical write is enabled.
Filtered Laravel AI/Intelligence group: OK (59 tests, 355 assertions).
