from fastapi.testclient import TestClient

from app.core.config import settings
from app.main import app


def test_correlation_requires_service_token(monkeypatch):
    monkeypatch.setattr(settings, "service_token", "test-service-secret")
    identifier = "12345678-1234-4234-8234-123456789abc"
    with TestClient(app) as client:
        assert client.get("/v1/health", headers={"X-Request-ID": identifier}).headers["X-Request-ID"] != identifier
        assert client.get("/v1/health", headers={"X-Request-ID": identifier, "Authorization": "Bearer test-service-secret"}).headers["X-Request-ID"] == identifier
