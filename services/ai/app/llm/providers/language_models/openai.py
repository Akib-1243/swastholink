"""OpenAI-compatible chat adapter. Never registered by the running service."""

import json
import re

import httpx
from pydantic import SecretStr

from app.llm.providers.base import GenerationRequest
from app.llm.providers.exceptions import ProviderRefused, ProviderTimeout, ProviderUnavailable

MODEL = re.compile(r"[A-Za-z0-9._:-]{1,120}")
KEY = re.compile(r"[A-Za-z0-9_-]{16,256}")


class OpenAIProvider:
    def __init__(
        self,
        client: httpx.AsyncClient,
        key: SecretStr,
        model: str,
        base_url: str = "https://api.openai.com/v1",
    ) -> None:
        if not MODEL.fullmatch(model) or not KEY.fullmatch(key.get_secret_value()):
            raise ValueError("Invalid provider configuration")
        if not base_url.startswith("https://"):
            raise ValueError("Provider requires HTTPS")
        self._client = client
        self._key = key
        self._model = model
        self._base_url = base_url.rstrip("/")

    async def generate(self, request: GenerationRequest) -> str:
        if request.model != self._model:
            raise ValueError("Model mismatch")
        try:
            async with self._client.stream(
                "POST",
                self._base_url + "/chat/completions",
                follow_redirects=False,
                headers={
                    "Authorization": "Bearer " + self._key.get_secret_value(),
                    "Content-Type": "application/json",
                },
                json={
                    "model": self._model,
                    "messages": [{"role": "user", "content": request.prompt}],
                    "temperature": 0,
                    "max_tokens": request.max_output_tokens,
                    "response_format": {"type": "json_object"},
                },
            ) as response:
                body = bytearray()
                async for chunk in response.aiter_bytes():
                    if len(body) + len(chunk) > 65536:
                        raise ProviderRefused("Oversized provider response")
                    body.extend(chunk)
                if response.status_code == 429 or response.status_code >= 500:
                    raise ProviderUnavailable("Provider unavailable")
                if response.status_code >= 400:
                    raise ProviderRefused("Provider rejected the request")
        except httpx.TimeoutException as exc:
            raise ProviderTimeout("Provider timed out") from exc
        except httpx.HTTPError as exc:
            raise ProviderUnavailable("Provider unavailable") from exc
        try:
            text = json.loads(body)["choices"][0]["message"]["content"]
            if not isinstance(text, str) or not text.strip():
                raise ValueError
            return text
        except (KeyError, IndexError, TypeError, ValueError):
            raise ProviderRefused("Invalid provider response") from None
