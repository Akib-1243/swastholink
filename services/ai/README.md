# Intelligence service

Phase 00 runs one private Uvicorn worker. Laravel owns business authorization and data. The running service has no connected database, permanent storage credentials, live provider, or clinical write routes. A pgvector adapter and SQL schema are present but not wired or live-tested. Use synthetic data only.

## Run locally

From `services/ai` with Python 3.14 and uv 0.8.22 installed, run the following commands.

```sh
uv sync --locked --extra dev
uv run --locked --extra dev uvicorn app.main:app --host 127.0.0.1 --port 8001 --workers 1 --no-access-log --no-proxy-headers
```

Settings come from the process environment. For a local file, pass `--env-file .env` to Uvicorn. Keep secrets out of source control. The default runtime uses `AI_ENV=production` and `AI_MODE=disabled`. Only `AI_ENV=local` enables interactive documentation. Set `RELEASE_SHA` to the full lowercase commit SHA for deployed builds.

| Path | Availability |
| --- | --- |
| `GET /v1/health` | Existing Laravel health probe |
| `GET /health/live` | Process liveness |
| `GET /health/ready` | HTTP client, execution slots and any enabled adapter have initialized |
| `POST /v1/evaluation/evaluate` | Only in explicit synthetic mode |
| `POST /v1/extraction/extract` | Authenticated, local/testing synthetic PNG or JPEG, up to 2 MiB |

The 16 additional POST operations in `app/api/v1/scenarios.py` are deterministic local exercises. They cover field lookup, explanations, summaries, classification, source checks, retrieval, simple normalized counts, aggregate counts and bounded multi-step runs. They accept fixed examples only. Execution status uses a single worker's memory for up to 128 runs and ten minutes. A restart discards this state. The checked OpenAPI artifact describes the synthetic configuration.

For local evaluation, use `AI_ENV=local` or `AI_ENV=testing` and set `AI_MODE=synthetic` and inject a random `AI_SERVICE_TOKEN` of at least 32 printable ASCII characters without spaces. Share this credential only with Laravel. Send a bearer token, `Content-Type: application/json` and an optional UUID `X-Request-ID`. The evaluation endpoint accepts only `{"fixture":"synthetic-source-check"}`. Success returns `{"mode":"synthetic","result":"passed","sources":["synthetic:alpha"]}`. This checks transport, validation and source handling. It does not measure a model's clinical quality.

For isolated extraction development, set `SWASTHOLINK_OCR_TOOLS` to the absolute evaluation tools directory and set `AI_OCR_SYNTHETIC_SHA256` to comma-separated, lowercase SHA-256 digests of approved synthetic images. Pass the same digest allowlist to Laravel, which only calls the loopback AI endpoint. Keep deployed AI disabled. [Model and workflow evidence](../../docs/integrations/AI_ARCHITECTURE.md)

The service accepts up to 256 KiB of JSON and two processing requests per worker. Laravel must coordinate global admission. Default timeouts are 3 seconds for connection, 15 seconds for provider work and 20 seconds for all processing. Failed evaluations return `application/problem+json` with `type`, `title`, `status` and `request_id`. Overload returns 429. Provider failures return 502, 503 or 504. No evaluation routes should be forwarded by the public gateway.

## Verify and regenerate

```sh
uv run --locked --extra dev pytest
uv run --locked --extra dev mypy app
uv run --locked --extra dev ruff check .
uv run --locked --extra dev python -m scripts.export_openapi
uv export --locked --no-dev --no-hashes --no-annotate --no-header --no-emit-project --output-file requirements.txt
```

The private OpenAPI snapshot describes the maximum supported surface including the opt-in fixture. Tests compare it against the registered routes. The lockfile controls installation. The exported requirements file is for compatibility and auditing.

## Vector persistence candidate

See `app/integrations/vector_store/pgvector.py` and `scripts/pgvector-schema.sql`. Run the migration only on an isolated database with an authorized migration owner. The adapter does not establish authorization or connect to a database; the caller supplies a locked DB-API driver and authorized scope. `python -m unittest discover -s tests/integration -p test_vector_store.py -v` verifies the adapter's parameterization and scope using mocks. Do not enable production AI until the driver, ingestion, consent recheck and model integration pass.

## Offline verification of the Gemini evaluation path

The local evaluation command uses the [Gemini generateContent API](https://ai.google.dev/api/generate-content) through the locked HTTPX client. FastAPI does not register this adapter. The application remains disabled by default. No key belongs in the portal, repository, arguments or logs.

Run `python -m pytest -q` in `services/ai` for offline checks. The tests use mocked HTTP and replayed responses. They do not validate model availability, provider terms, costs or clinical quality.

Only after the owner approves a model, synthetic transmission, quota and cost, inject `GEMINI_API_KEY` into the evaluation process environment. With `AI_ENV=testing` and `AI_MODE=disabled`, the opt-in command is `python -m evaluations.regression.run_regression --model APPROVED_MODEL_ID --allow-external-synthetic`. Replace the model placeholder with the approved Gemini ID. It sends up to five fixed cases, sequentially, without retries. Each case has a 15-second deadline and a 128-token output cap. The first failure stops the run. Results contain case names and verdicts only. No upload or user prompt is accepted.

Rollback by stopping use of the evaluation command and removing its process credential. No database or application configuration change is required.

The evaluation CLI also reads `GEMINI_API_KEY` from the ignored `services/ai/.env` when the process variable is absent. Keep the key local. The proposed free-tier model is `gemini-3.1-flash-lite`. Check the project tier and [Google pricing](https://ai.google.dev/gemini-api/docs/pricing) before use. The CLI cannot determine billing status.

## OpenRouter qualification for fictional source checks

The ignored local file `services/ai/.env` may contain `OPENROUTER_API_KEY`. Keep it out of Laravel, browsers, Git, command arguments and logs. With `AI_ENV=testing` and `AI_MODE=disabled`, run the following from the locked environment in `services/ai` only with owner approval to transmit the five fixed fictional cases.

```sh
python -m evaluations.regression.run_regression --provider openrouter --model liquid/lfm-3-1.7b:free --allow-external-synthetic
```

The adapter uses the locked HTTPX client and checks the public model catalog. It requires a listed free model with structured output, zero input, output and request price ceilings, no fallback and no provider data collection. Requests have a 15-second deadline and a 128-token response limit. Stop on any failure. A provider routing refusal leaves the local deterministic workflow available. See [routing controls](https://openrouter.ai/docs/guides/routing/provider-selection) and [free model limits](https://openrouter.ai/docs/api/reference/limits).

Keep `AI_VERIFIED_OPENROUTER_MODEL` unset until the exact model passes qualification and end-to-end verification. Only in local synthetic mode, use the same verified ID in both services and supply the separate model key to FastAPI only. Create the disabled settings and review the model shown for assistant and knowledge before enabling. When selected, only fixed assistant, report field and glossary examples receive a source check. Requests require a matching approved model header and correct result and citation checks. OCR, uploads and user records never go to this provider. Clear the verified model ID in both processes and re-review the local model to roll back.

## Keyless report evaluation

From `services/ai`, run `python -m evaluations.regression.offline_report` to review the four fixed fields, or append `--field "Folder color"` for one field. This command accepts only built-in fictional examples and does not contact any provider. It uses TF-IDF ranking followed by exact field matching. It quotes values with line references and withholds conflicting or missing answers. It repeats the lookup against the supplied snapshot before returning a result.

The local suite passed 91 tests and 7 subtests including conflicting, changed and withdrawn evidence. This benchmark has no connection to patient documents, application authorization, live models or clinical decisions. No API or schema changes are required. To roll back, stop using the standalone command.

## Local feature modules, 20 December 2026

The placeholder modules behind the 17 features now have bounded, dependency-free local
implementations with tests: retrieval context assembly (source filter, redaction, word
budget), versioned knowledge ingestion and indexing, provenance records, assistant
conversation, memory, prompt rendering, response assembly and chunking, deterministic
clinical draft summarisation with validation and reference-only escalation (never a
recommendation), evaluation metrics, scoring, regression and evaluator, provider
capability, failure and fallback types, an OpenAI-compatible language and embedding
adapter that is never registered, the prompt loader and template registry, a bounded
TTL cache, a business API client, object-key validation, an in-process queue and worker
helpers, and the API-layer request/response types.

The mounted HTTP surface is unchanged: the health probes plus the 18 synthetic-mode
operations registered in app/api/v1/scenarios.py. No live model, database or storage
credential is used; AI_ENABLED=false and AI_MODE=disabled remain the defaults.
python -m pytest -q runs 205 tests (previously 150).
