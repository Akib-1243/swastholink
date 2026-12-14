import httpx
import pytest
from fastapi import FastAPI

from app.core.health.router import probe_router

pytestmark = pytest.mark.asyncio


async def test_health(client):
    response = await client.get("/v1/health")
    assert response.status_code == 200
    assert response.json() == {"status": "ok"}


async def test_live_and_ready_probes(client):
    live = await client.get("/health/live")
    ready = await client.get("/health/ready")
    assert live.status_code == 200
    assert live.json() == {"status": "live"}
    assert ready.status_code == 200
    assert ready.json() == {"status": "ready"}


async def test_readiness_fails_without_initialized_resources():
    test_app = FastAPI()
    test_app.include_router(probe_router)
    async with httpx.AsyncClient(
        transport=httpx.ASGITransport(app=test_app), base_url="http://ai"
    ) as session:
        response = await session.get("/health/ready")
    assert response.status_code == 503
    assert response.json() == {"status": "unavailable"}


async def test_unimplemented_endpoint_not_exposed(client):
    assert (await client.get("/v1/assistant")).status_code == 404
    assert (await client.post("/v1/evaluation/evaluate")).status_code == 404
