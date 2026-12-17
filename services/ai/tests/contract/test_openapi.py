import json
from pathlib import Path

from app.core.config import Settings
from app.main import create_app
from scripts.export_openapi import private_schema


def test_private_surface():
    probes = {"/v1/health", "/health/live", "/health/ready"}
    disabled = create_app(Settings(mode="disabled")).openapi()
    assert set(disabled["paths"]) == probes
    schema = private_schema()
    assert set(schema["paths"]) == probes | {
        "/v1/assistant/messages",
        "/v1/assistant/explain-report",
        "/v1/agents/runs",
        "/v1/clinical-intelligence/clinical-summary",
        "/v1/operational-intelligence/summarize",
        "/v1/population-health/aggregate-insights",
        "/v1/knowledge/search",
        "/v1/retrieval/search",
        "/v1/embeddings/embed",
        "/v1/documents/analyze",
        "/v1/summarization/summarize",
        "/v1/classification/classify",
        "/v1/recommendations/suggest",
        "/v1/workflows/runs",
        "/v1/executions/status",
        "/v1/safety/check",
        "/v1/evaluation/evaluate",
        "/v1/extraction/extract",
    }
    operation = schema["paths"]["/v1/evaluation/evaluate"]["post"]
    assert operation["security"] == [{"HTTPBearer": []}]
    committed = Path(__file__).resolve().parents[2] / "openapi.json"
    assert schema == json.loads(committed.read_text(encoding="utf-8"))
