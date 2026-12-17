import asyncio
import json
from uuid import uuid4

import httpx
import pytest

from app.core.config import Settings
from app.llm.providers.synthetic import SyntheticProvider
from app.main import create_app

TOKEN = "test-only-synthetic-evaluation-token"
AUTH = {"Authorization": "Bearer " + TOKEN}
PATH = "/v1/evaluation/evaluate"
PAYLOAD = {"fixture": "synthetic-source-check"}
pytestmark = pytest.mark.asyncio


@pytest.fixture
def service():
    return create_app(
        Settings(environment="testing", mode="synthetic", service_token=TOKEN)
    )


async def test_missing_adapter_fails_readiness_without_affecting_liveness(
    client, service
):
    service.state.provider = None
    assert (await client.get("/health/live")).status_code == 200
    assert (await client.get("/health/ready")).status_code == 503
    assert (await client.post(PATH, json=PAYLOAD, headers=AUTH)).status_code == 503


async def test_synthetic_fixture_and_lifespan(client, service):
    assert service.state.http.timeout.connect == 3
    assert service.state.http.timeout.read == 15
    assert not service.state.http.trust_env
    assert not service.state.http.follow_redirects
    for path in ("/openapi.json", "/docs", "/redoc"):
        assert (await client.get(path)).status_code == 404
    for _ in range(2):
        correlation = str(uuid4())
        response = await client.post(
            PATH, json=PAYLOAD, headers={**AUTH, "X-Request-ID": correlation}
        )
        assert response.status_code == 200
        assert response.headers["x-request-id"] == correlation
        assert response.headers["cache-control"] == "no-store, private"
        assert response.json() == {
            "mode": "synthetic",
            "result": "passed",
            "sources": ["synthetic:alpha"],
        }


async def test_auth_precedes_parsing(client):
    forged = str(uuid4())
    for headers in (
        [],
        [("Authorization", "Bearer wrong")],
        [*AUTH.items(), ("Authorization", "Bearer wrong")],
    ):
        response = await client.post(
            PATH, content=b"invalid", headers=[*headers, ("X-Request-ID", forged)]
        )
        assert response.status_code == 401
        assert response.headers["x-request-id"] != forged
        assert response.headers["www-authenticate"] == "Bearer"
    preflight = await client.options(
        PATH, headers={"Origin": "https://browser.invalid"}
    )
    assert "access-control-allow-origin" not in preflight.headers


async def test_body_limits_and_untrusted_data(client, capsys):
    invalid = await client.post(
        PATH, json={**PAYLOAD, "prompt": "sensitive-marker"}, headers=AUTH
    )
    assert invalid.status_code == 422
    wrong_type = await client.post(PATH, content=b"{}", headers=AUTH)
    assert wrong_type.status_code == 415
    await client.get("/unmatched/sensitive-marker?key=sensitive-marker")

    async def chunks():
        yield b" " * (256 * 1024)
        yield b"{}"

    for content in (chunks(), b"x" * 262145):
        response = await client.post(
            PATH, content=content, headers={**AUTH, "Content-Type": "application/json"}
        )
        assert response.status_code == 413
        assert response.headers["content-type"].startswith("application/problem+json")
        assert response.json()["request_id"] == response.headers["x-request-id"]

    logs = capsys.readouterr().out
    assert "sensitive-marker" not in logs + invalid.text
    assert TOKEN not in logs
    events = [json.loads(line) for line in logs.splitlines()]
    assert events[0]["status"] == 422
    assert events[0]["request_id"] == invalid.headers["x-request-id"]
    assert events[2]["route"] == "unmatched"


@pytest.mark.parametrize(
    "output,status",
    [
        ('{"sources":["unknown"]}', 502),
        ('{"sources":["synthetic:beta"]}', 502),
        ('{"sources":["synthetic:alpha"], "extra":1}', 502),
        ("invalid", 502),
        (" " * 1025, 502),
        (httpx.ConnectError("sensitive-marker"), 503),
        (httpx.ReadTimeout("sensitive-marker"), 504),
        (RuntimeError("sensitive-marker"), 500),
    ],
)
async def test_provider_failures(client, service, capsys, output, status):
    class FaultyProvider:
        async def generate(self, request):
            if isinstance(output, Exception):
                raise output
            return output

    service.state.provider = FaultyProvider()
    response = await client.post(PATH, json=PAYLOAD, headers=AUTH)
    assert response.status_code == status
    assert "sensitive-marker" not in response.text + capsys.readouterr().out
    assert response.json()["request_id"] == response.headers["x-request-id"]
    service.state.provider = SyntheticProvider()
    assert (await client.post(PATH, json=PAYLOAD, headers=AUTH)).status_code == 200


async def test_concurrency_and_context_isolation(client, service):
    gate = asyncio.Event()
    started = asyncio.Queue()

    class WaitingProvider(SyntheticProvider):
        async def generate(self, request):
            started.put_nowait(True)
            await gate.wait()
            return await super().generate(request)

    service.state.provider = WaitingProvider()
    ids = [str(uuid4()), str(uuid4())]
    requests = [
        asyncio.create_task(
            client.post(PATH, json=PAYLOAD, headers={**AUTH, "X-Request-ID": rid})
        )
        for rid in ids
    ]
    try:
        async with asyncio.timeout(2):
            await started.get()
            await started.get()
            rejected = await client.post(PATH, json=PAYLOAD, headers=AUTH)
            assert rejected.status_code == 429
            assert rejected.headers["retry-after"] == "1"
            assert (await client.get("/health/live")).status_code == 200
    finally:
        gate.set()
        responses = await asyncio.gather(*requests)
    assert [response.status_code for response in responses] == [200, 200]
    assert [response.headers["x-request-id"] for response in responses] == ids


async def test_deadlines_cancel_work_and_release_slots(client, service):
    cancelled = asyncio.Event()

    class SlowProvider:
        async def generate(self, request):
            try:
                await asyncio.Event().wait()
            finally:
                cancelled.set()

    service.state.settings = Settings(
        environment="testing",
        mode="synthetic",
        service_token=TOKEN,
        connect_timeout=0.005,
        provider_timeout=0.02,
        request_timeout=0.1,
    )
    service.state.execution_slots = asyncio.BoundedSemaphore(1)
    service.state.provider = SlowProvider()
    response = await client.post(PATH, json=PAYLOAD, headers=AUTH)
    assert response.status_code == 504
    assert cancelled.is_set()

    async def stalled_upload():
        yield b"{"
        await asyncio.sleep(2)

    response = await client.post(
        PATH,
        content=stalled_upload(),
        headers={**AUTH, "Content-Type": "application/json"},
    )
    assert response.status_code == 504
    service.state.provider = SyntheticProvider()
    assert (await client.post(PATH, json=PAYLOAD, headers=AUTH)).status_code == 200
