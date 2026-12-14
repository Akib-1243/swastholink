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
