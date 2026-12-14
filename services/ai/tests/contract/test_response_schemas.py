import pytest


@pytest.mark.asyncio
async def test_unknown_route_problem_contract(client):
    response = await client.get("/v1/nonexistent")
    assert response.status_code == 404
    assert response.headers["content-type"].startswith("application/problem+json")
    assert response.headers["cache-control"] == "no-store, private"
    body = response.json()
    assert body["status"] == 404
    assert body["type"] == "about:blank"
    assert body["request_id"] == response.headers["x-request-id"]
    assert "detail" not in body
