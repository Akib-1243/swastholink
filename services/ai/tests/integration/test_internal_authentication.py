from fastapi import Depends, FastAPI
from fastapi.testclient import TestClient

from app.core.config import settings
from app.core.security import require_service_token


def test_service_token_dependency_fails_closed(monkeypatch):
    # Test-only route: no protected production endpoint is activated.
    probe = FastAPI()

    @probe.get("/probe", dependencies=[Depends(require_service_token)])
    def protected_probe():
        return {"status": "ok"}

    with TestClient(probe) as client:
        monkeypatch.setattr(settings, "service_token", "")
        assert client.get("/probe").status_code == 503
        monkeypatch.setattr(settings, "service_token", "test-service-secret")
        for value in ("", "Bearer wrong", "Basic test-service-secret"):
            assert client.get("/probe", headers={"Authorization": value}).status_code == 401
        assert client.get("/probe", headers={"Authorization": "Bearer test-service-secret"}).status_code == 200
