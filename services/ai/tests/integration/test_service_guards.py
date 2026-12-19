import httpx
import pytest

from app.core.config import Settings
from app.main import create_app

pytestmark = pytest.mark.asyncio


async def test_caller_over_the_rate_limit_gets_429():
    service = create_app(
        Settings(
            environment="testing",
            mode="disabled",
            service_token="",
            rate_limit_per_minute=2,
        )
    )
    async with (
        service.router.lifespan_context(service),
        httpx.AsyncClient(
            transport=httpx.ASGITransport(app=service), base_url="http://ai"
        ) as client,
    ):
        codes = [(await client.get("/v1/health")).status_code for _ in range(3)]
        limited = await client.get("/v1/health")
    assert codes == [200, 200, 429]
    assert limited.status_code == 429
    assert limited.headers["retry-after"] == "1"
    assert limited.headers["content-type"].startswith("application/problem+json")


async def test_unhandled_error_is_logged_by_type_and_hidden(capsys):
    service = create_app(
        Settings(environment="testing", mode="disabled", service_token="")
    )

    @service.get("/v1/explode")
    async def explode():
        raise RuntimeError("secret detail that must not be logged")

    async with (
        service.router.lifespan_context(service),
        httpx.AsyncClient(
            transport=httpx.ASGITransport(app=service), base_url="http://ai"
        ) as client,
    ):
        response = await client.get("/v1/explode")

    output = capsys.readouterr().out
    assert response.status_code == 500
    assert response.headers["content-type"].startswith("application/problem+json")
    assert "http.unhandled_error" in output
    assert "RuntimeError" in output
    assert "secret detail" not in output
    assert "secret detail" not in response.text
