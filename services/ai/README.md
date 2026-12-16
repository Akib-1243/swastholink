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

To exercise the adapter, set `AI_MODE=synthetic` and inject a random `AI_SERVICE_TOKEN` of at least 32 printable ASCII characters without spaces. Share this credential only with Laravel. Send a bearer token, `Content-Type: application/json` and an optional UUID `X-Request-ID`. The only accepted fixture is `{"fixture":"synthetic-source-check"}`. Success returns `{"mode":"synthetic","result":"passed","sources":["synthetic:alpha"]}`. This checks transport, validation and source handling. It does not measure a model's clinical quality.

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

## Keyless report evaluation

From `services/ai`, run `python -m evaluations.regression.offline_report` to review the four fixed fields, or append `--field "Folder color"` for one field. This command accepts only built-in fictional examples and does not contact any provider. It uses TF-IDF ranking followed by exact field matching. It quotes values with line references and withholds conflicting or missing answers. It repeats the lookup against the supplied snapshot before returning a result.

The local suite passed 91 tests and 7 subtests including conflicting, changed and withdrawn evidence. This benchmark has no connection to patient documents, application authorization, live models or clinical decisions. No API or schema changes are required. To roll back, stop using the standalone command.
