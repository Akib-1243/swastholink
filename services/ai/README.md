# Intelligence service

Phase 00 runs one private Uvicorn worker. Laravel owns business authorization and data. This service has no database, permanent storage credentials, live provider, or clinical write routes. Use synthetic data only.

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

To exercise the adapter, set `AI_MODE=synthetic` and inject a random `AI_SERVICE_TOKEN` of at least 32 printable ASCII characters without spaces. Share this credential only with Laravel. Send a bearer token, `Content-Type: application/json` and an optional UUID `X-Request-ID`. The only accepted fixture is `{"fixture":"synthetic-source-check"}`. Success returns `{"mode":"synthetic","result":"passed","sources":["synthetic:alpha"]}`. This checks transport, validation and source handling. It does not measure a model's clinical quality.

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
