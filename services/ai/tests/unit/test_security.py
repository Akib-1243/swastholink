from types import SimpleNamespace

import pytest
from fastapi import HTTPException
from fastapi.testclient import TestClient

from app.core import security
from app.core.security import require_service_token
from app.main import app


def test_health_headers():
    response = TestClient(app).get("/v1/health")
    assert response.headers["cache-control"] == "no-store, private"
    assert response.headers["x-content-type-options"] == "nosniff"
    assert response.headers["x-request-id"]


def test_token_fails_closed(monkeypatch):
    monkeypatch.setattr(security, "settings", SimpleNamespace(service_token=""))
    with pytest.raises(HTTPException) as exc:
        require_service_token("Bearer anything")
    assert exc.value.status_code == 503


def test_token_validation(monkeypatch):
    monkeypatch.setattr(security, "settings", SimpleNamespace(service_token="test-only"))
    with pytest.raises(HTTPException) as exc:
        require_service_token("Bearer wrong")
    assert exc.value.status_code == 401
    require_service_token("Bearer test-only")
