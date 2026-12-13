from app.main import app


def test_private_surface():
    assert set(app.openapi()["paths"]) == {
        "/v1/health",
        "/health/live",
        "/health/ready",
    }
