import httpx
import pytest

from app.llm.providers.base import GenerationRequest
from app.llm.providers.registry import ProviderRegistry
from app.llm.providers.synthetic import SyntheticProvider


@pytest.mark.asyncio
async def test_unavailable_provider_and_unsupported_fixture_fail_closed():
    registry = ProviderRegistry()
    provider = SyntheticProvider()
    registry.register("synthetic", provider)
    with pytest.raises(ValueError):
        registry.register("synthetic", provider)
    with pytest.raises(LookupError):
        registry.resolve("live")
    request = GenerationRequest(
        model="unknown", prompt="synthetic-marker", max_output_tokens=1
    )
    assert "synthetic-marker" not in repr(request)
    with pytest.raises(ValueError):
        await registry.resolve("synthetic").generate(request)


@pytest.mark.asyncio
@pytest.mark.parametrize(
    ("status", "payload", "expected"),
    [
        (
            200,
            {
                "candidates": [
                    {"finishReason": "STOP", "content": {"parts": [{"text": "{}"}]}}
                ]
            },
            "{}",
        ),
        (200, {"candidates": []}, ValueError),
        (
            200,
            {
                "candidates": [
                    {
                        "finishReason": "MAX_TOKENS",
                        "content": {"parts": [{"text": "{}"}]},
                    }
                ]
            },
            ValueError,
        ),
        (200, {"text": "x" * 65536}, ValueError),
        (307, {}, httpx.HTTPStatusError),
        (429, {}, httpx.HTTPStatusError),
    ],
)
async def test_gemini_transport(status, payload, expected):
    import json

    from pydantic import SecretStr

    from app.llm.providers.language_models.gemini import GeminiProvider

    key = SecretStr("test-only-placeholder")
    model = "gemini-test"

    def handle(request):
        assert request.url.host == "generativelanguage.googleapis.com"
        assert request.url.path == "/v1beta/models/gemini-test:generateContent"
        assert not request.url.query
        assert request.headers["x-goog-api-key"] == key.get_secret_value()
        assert json.loads(request.content)["generationConfig"]["maxOutputTokens"] == 128
        return httpx.Response(
            status, json=payload, headers={"Location": "https://example.invalid"}
        )

    async with httpx.AsyncClient(
        transport=httpx.MockTransport(handle), follow_redirects=True
    ) as client:
        provider = GeminiProvider(client, key, model)
        request = GenerationRequest(
            model=model, prompt="synthetic", max_output_tokens=128
        )
        if isinstance(expected, str):
            assert await provider.generate(request) == expected
        else:
            with pytest.raises(expected):
                await provider.generate(request)
        with pytest.raises(ValueError):
            await provider.generate(request.model_copy(update={"model": "other"}))
