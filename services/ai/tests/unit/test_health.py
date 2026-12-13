from fastapi import FastAPI
from fastapi.testclient import TestClient

from app.core.health.router import probe_router
from app.main import app


def test_health():
    with TestClient(app) as client:
        response = client.get("/v1/health")
        assert response.status_code == 200
        assert response.json() == {"status": "ok"}


def test_live_and_ready_probes():
    with TestClient(app) as client:
        live = client.get("/health/live")
        ready = client.get("/health/ready")

    assert live.status_code == 200
    assert live.json() == {"status": "live"}
    assert ready.status_code == 200
    assert ready.json() == {"status": "ready"}


def test_readiness_fails_without_initialized_resources():
    test_app = FastAPI()
    test_app.include_router(probe_router)

    response = TestClient(test_app).get("/health/ready")

    assert response.status_code == 503
    assert response.json() == {"status": "unavailable"}


def test_unimplemented_endpoint_not_exposed():
    assert TestClient(app).get("/v1/assistant").status_code == 404
