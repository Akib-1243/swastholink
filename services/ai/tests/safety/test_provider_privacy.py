import httpx
import pytest
from pydantic import SecretStr

from app.llm.providers.embedding_models.openai import OpenAIEmbeddingProvider
from app.llm.providers.language_models.gemini import GeminiProvider
from app.llm.providers.language_models.openai import OpenAIProvider


def test_provider_configs_reject_short_or_empty_keys():
    client = httpx.AsyncClient()
    with pytest.raises(ValueError):
        OpenAIProvider(client, SecretStr("short"), "gpt-test")
    with pytest.raises(ValueError):
        OpenAIEmbeddingProvider(client, SecretStr(""), "embed-test")
    with pytest.raises(ValueError):
        GeminiProvider(client, SecretStr("short"), "gemini-2.0-flash")


def test_provider_requires_https_base_url():
    client = httpx.AsyncClient()
    with pytest.raises(ValueError):
        OpenAIProvider(client, SecretStr("a" * 32), "gpt-test", "http://insecure.invalid")
