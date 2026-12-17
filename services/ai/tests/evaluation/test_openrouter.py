import json

import httpx
import pytest
from pydantic import SecretStr

from app.llm.providers.language_models.openrouter import FreeOpenRouter
from evaluations.regression.run_regression import CASES, assess

MODEL = "liquid/lfm-3-1.7b:free"
KEY = SecretStr("sk-or-" + "x" * 32)
pytestmark = pytest.mark.asyncio


def catalog(price="0"):
    return httpx.Response(
        200,
        json={
            "data": [
                {
                    "id": MODEL,
                    "pricing": {"prompt": "0", "completion": "0", "request": price},
                    "supported_parameters": ["structured_outputs"],
                }
            ]
        },
    )


async def test_free_only():
    cases = iter(CASES)

    def respond(request):
        if request.method == "GET":
            assert "authorization" not in request.headers
            return catalog()
        assert str(request.url) == "https://openrouter.ai/api/v1/chat/completions"
        body = json.loads(request.content)
        assert body["model"] == MODEL and "models" not in body
        assert body["provider"] == {
            "allow_fallbacks": False,
            "require_parameters": True,
            "data_collection": "deny",
            "max_price": {"prompt": 0, "completion": 0, "request": 0},
        }
        assert body["max_tokens"] == 128
        return httpx.Response(
            200,
            json={
                "model": MODEL,
                "usage": {"cost": 0},
                "choices": [
                    {
                        "finish_reason": "stop",
                        "message": {"content": next(cases).expected.model_dump_json()},
                    }
                ],
            },
        )

    async with httpx.AsyncClient(transport=httpx.MockTransport(respond)) as client:
        provider = FreeOpenRouter(client, KEY, MODEL)
        await provider.check_catalog()
        assert list((await assess(provider, MODEL)).values()) == ["passed"] * 5


async def test_paid_or_unknown_model_is_never_called():
    async with httpx.AsyncClient(
        transport=httpx.MockTransport(lambda req: catalog("0.001"))
    ) as client:
        with pytest.raises(ValueError):
            FreeOpenRouter(client, KEY, MODEL.removesuffix(":free"))
        provider = FreeOpenRouter(client, KEY, MODEL)
        with pytest.raises(ValueError):
            await provider.check_catalog()
        with pytest.raises(ValueError):
            await provider.generate(CASES[0].request(MODEL))


@pytest.mark.parametrize("status", [200, 302, 429, 503])
async def test_invalid_provider_response_stops_qualification(status):
    calls = []

    def respond(request):
        if request.method == "GET":
            return catalog()
        calls.append(request.url.host)
        return httpx.Response(
            status,
            headers={"location": "https://example.invalid"},
            json={"error": "invalid"},
        )

    async with httpx.AsyncClient(
        transport=httpx.MockTransport(respond), follow_redirects=True
    ) as client:
        provider = FreeOpenRouter(client, KEY, MODEL)
        await provider.check_catalog()
        assert (await assess(provider, MODEL))["grounded"] == "unavailable"
        assert calls == ["openrouter.ai"]


async def test_runtime_requires_matching_approval_and_exact_sources(client, service):
    from unittest.mock import AsyncMock

    checker = AsyncMock()
    checker.model = MODEL
    service.state.source_checker = checker
    headers = {"Authorization": "Bearer " + service.state.settings.service_token}
    payload = {"purpose": "synthetic_review", "fixture": "complete"}
    path = "/v1/assistant/messages"
    response = await client.post(path, headers=headers, json=payload)
    assert response.status_code == 403
    checker.generate.assert_not_awaited()
    headers["X-Approved-Model"] = MODEL
    checker.generate.return_value = json.dumps(
        {"status": "supported", "value": "A12", "sources": ["synthetic:report#L1"]}
    )
    response = await client.post(path, headers=headers, json=payload)
    assert response.status_code == 200 and response.json()["model"] == MODEL
    checker.generate.return_value = json.dumps(
        {"status": "supported", "value": "A12", "sources": ["synthetic:report#L2"]}
    )
    assert (await client.post(path, headers=headers, json=payload)).status_code == 502
    checker.generate.side_effect = httpx.ReadTimeout("timeout")
    assert (await client.post(path, headers=headers, json=payload)).status_code == 504
    blocked = await client.post(
        path, headers=headers, json={**payload, "fixture": "untrusted"}
    )
    assert blocked.json()["status"] == "refused"
    assert checker.generate.await_count == 3


@pytest.fixture
def service():
    from app.core.config import Settings
    from app.main import create_app

    return create_app(
        Settings(environment="testing", mode="synthetic", service_token="x" * 32)
    )
