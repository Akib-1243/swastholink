"""Gemini REST adapter for an explicitly selected model, outside the app runtime."""

import json
import re

import httpx
from pydantic import SecretStr

from app.llm.providers.base import GenerationRequest


class GeminiProvider:
    def __init__(self, client: httpx.AsyncClient, key: SecretStr, model: str):
        if not re.fullmatch(r"gemini-[a-z0-9][a-z0-9.-]{0,119}", model):
            raise ValueError("Expected an explicit Gemini model ID")
        if not re.fullmatch(r"[A-Za-z0-9_-]{16,256}", key.get_secret_value()):
            raise ValueError("Invalid provider configuration")
        self._client = client
        self._key = key
        self._model = model

    async def generate(self, request: GenerationRequest) -> str:
        if request.model != self._model:
            raise ValueError("Model mismatch")
        url = f"https://generativelanguage.googleapis.com/v1beta/models/{self._model}:generateContent"
        async with self._client.stream(
            "POST",
            url,
            follow_redirects=False,
            headers={"x-goog-api-key": self._key.get_secret_value()},
            json={
                "contents": [{"role": "user", "parts": [{"text": request.prompt}]}],
                "generationConfig": {
                    "temperature": 0,
                    "candidateCount": 1,
                    "responseMimeType": "application/json",
                    "maxOutputTokens": request.max_output_tokens,
                },
            },
        ) as response:
            response.raise_for_status()
            body = bytearray()
            async for chunk in response.aiter_bytes():
                if len(body) + len(chunk) > 65536:
                    raise ValueError("Oversized provider response")
                body.extend(chunk)
        try:
            data = json.loads(body)
            [candidate] = data["candidates"]
            [part] = candidate["content"]["parts"]
            text = part["text"]
            if (
                candidate["finishReason"] != "STOP"
                or part.get("thought")
                or not isinstance(text, str)
                or not text.strip()
            ):
                raise ValueError
            return text
        except KeyError, TypeError, ValueError, RecursionError:
            raise ValueError("Invalid provider response") from None
