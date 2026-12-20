import asyncio

import pytest

from app.llm.providers import exceptions
from app.llm.providers.base import GenerationRequest
from app.llm.providers.fallback import FallbackProvider


class Failing:
    def __init__(self, error):
        self.error = error

    async def generate(self, request):
        raise self.error


class Working:
    async def generate(self, request):
        return "ok"


def make_request():
    return GenerationRequest(model="m", prompt="p", max_output_tokens=8)


def test_fallback_to_second_provider_on_unavailable():
    provider = FallbackProvider([Failing(exceptions.ProviderUnavailable("down")), Working()])
    assert asyncio.run(provider.generate(make_request())) == "ok"


def test_refusal_does_not_fall_back():
    provider = FallbackProvider([Failing(exceptions.ProviderRefused("no")), Working()])
    with pytest.raises(exceptions.ProviderRefused):
        asyncio.run(provider.generate(make_request()))


def test_no_providers_rejected():
    with pytest.raises(ValueError):
        FallbackProvider([])
