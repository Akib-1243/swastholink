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
        "/v1/evaluation/evaluate",
        "/v1/extraction/extract",
    }
    operation = schema["paths"]["/v1/evaluation/evaluate"]["post"]
    assert operation["security"] == [{"HTTPBearer": []}]
    committed = Path(__file__).resolve().parents[2] / "openapi.json"
    assert schema == json.loads(committed.read_text(encoding="utf-8"))
