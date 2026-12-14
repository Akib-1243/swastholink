import pytest


@pytest.mark.asyncio
async def test_correlation_requires_service_token(client, service):
    service.state.settings.service_token = "test-service-secret"
    identifier = "12345678-1234-4234-8234-123456789abc"
    headers = {"X-Request-ID": identifier}
    anonymous = await client.get("/v1/health", headers=headers)
    assert anonymous.headers["X-Request-ID"] != identifier
    headers["Authorization"] = "Bearer test-service-secret"
    authenticated = await client.get("/v1/health", headers=headers)
    assert authenticated.headers["X-Request-ID"] == identifier
