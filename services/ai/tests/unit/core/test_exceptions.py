from fastapi.testclient import TestClient

from app.main import app


def test_problem():
    response = TestClient(app).get("/not-registered")
    assert response.status_code == 404
    assert response.headers["content-type"] == "application/problem+json"
    assert response.json()["request_id"] == response.headers["x-request-id"]
