import httpx
import pytest
from fastapi import Depends, FastAPI

from app.api.dependencies import require_service_token
from app.core.config import settings


@pytest.mark.asyncio
async def test_service_token_dependency_fails_closed(monkeypatch):
    probe = FastAPI()

    @probe.get("/probe", dependencies=[Depends(require_service_token)])
    def protected_probe():
        return {"status": "ok"}

    async with httpx.AsyncClient(
        transport=httpx.ASGITransport(app=probe), base_url="http://ai"
    ) as client:
        monkeypatch.setattr(settings, "service_token", "")
        assert (await client.get("/probe")).status_code == 503
        monkeypatch.setattr(settings, "service_token", "test-service-secret")
        for value in ("", "Bearer wrong", "Basic test-service-secret"):
            response = await client.get("/probe", headers={"Authorization": value})
            assert response.status_code == 401
        response = await client.get(
            "/probe", headers={"Authorization": "Bearer test-service-secret"}
        )
        assert response.status_code == 200
