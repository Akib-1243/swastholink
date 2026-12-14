import pytest


@pytest.mark.asyncio
async def test_problem(client):
    response = await client.get("/not-registered")
    assert response.status_code == 404
    assert response.headers["content-type"] == "application/problem+json"
    assert response.json()["request_id"] == response.headers["x-request-id"]
