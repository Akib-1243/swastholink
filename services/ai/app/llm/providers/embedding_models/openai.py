"""OpenAI-compatible embeddings adapter. Never registered by the running service."""

import httpx
from pydantic import SecretStr

from app.llm.providers.embedding_models.base import EmbeddingRequest, EmbeddingResponse
from app.llm.providers.exceptions import ProviderRefused, ProviderTimeout, ProviderUnavailable


class OpenAIEmbeddingProvider:
    def __init__(
        self,
        client: httpx.AsyncClient,
        key: SecretStr,
        model: str,
        base_url: str = "https://api.openai.com/v1",
    ) -> None:
        secret = key.get_secret_value()
        if not 16 <= len(secret) <= 256 or not model or len(model) > 120:
            raise ValueError("Invalid provider configuration")
        if not base_url.startswith("https://"):
            raise ValueError("Provider requires HTTPS")
        self._client = client
        self._key = key
        self._model = model
        self._base_url = base_url.rstrip("/")

    async def embed(self, request: EmbeddingRequest) -> EmbeddingResponse:
        if request.model != self._model:
            raise ValueError("Model mismatch")
        try:
            response = await self._client.post(
                self._base_url + "/embeddings",
                headers={"Authorization": "Bearer " + self._key.get_secret_value()},
                json={"model": self._model, "input": request.input},
                follow_redirects=False,
            )
        except httpx.TimeoutException as exc:
            raise ProviderTimeout("Provider timed out") from exc
        except httpx.HTTPError as exc:
            raise ProviderUnavailable("Provider unavailable") from exc
        if response.status_code == 429 or response.status_code >= 500:
            raise ProviderUnavailable("Provider unavailable")
        if response.status_code >= 400:
            raise ProviderRefused("Provider rejected the request")
        try:
            vector = response.json()["data"][0]["embedding"]
            if not isinstance(vector, list) or not 1 <= len(vector) <= 4096:
                raise ValueError
            if any(not isinstance(v, (int, float)) or isinstance(v, bool) for v in vector):
                raise ValueError
            return EmbeddingResponse(model=self._model, vector=[float(v) for v in vector])
        except (KeyError, IndexError, TypeError, ValueError):
            raise ProviderRefused("Invalid provider response") from None
