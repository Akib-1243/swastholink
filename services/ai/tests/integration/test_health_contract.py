import pytest


@pytest.mark.asyncio
@pytest.mark.parametrize(
    "path,status",
    [("/v1/health", "ok"), ("/health/live", "live"), ("/health/ready", "ready")],
)
async def test_health_contract(client, path, status):
    response = await client.get(path)
    assert response.status_code == 200
    assert response.json() == {"status": status}
    assert response.headers["cache-control"] == "no-store, private"
