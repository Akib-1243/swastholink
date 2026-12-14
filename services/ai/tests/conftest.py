import httpx
import pytest
import pytest_asyncio

from app.core.config import Settings
from app.main import create_app


@pytest.fixture
def service():
    return create_app(
        Settings(environment="testing", mode="disabled", service_token="")
    )


@pytest_asyncio.fixture
async def client(service):
    async with (
        service.router.lifespan_context(service),
        httpx.AsyncClient(
            transport=httpx.ASGITransport(app=service), base_url="http://ai"
        ) as session,
    ):
        yield session
    assert service.state.http.is_closed
    assert service.state.execution_slots is None
    assert service.state.provider is None
