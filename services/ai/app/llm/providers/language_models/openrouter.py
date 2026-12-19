"""OpenRouter qualification with zero-cost text requests and no model fallback."""

import json
import re
from decimal import Decimal, InvalidOperation
from time import monotonic

import httpx
from pydantic import SecretStr

from app.llm.providers.base import GenerationRequest

ROOT = "https://openrouter.ai/api/v1"
FREE_MODELS = frozenset(
    {"liquid/lfm-3-1.7b:free", "nvidia/nemotron-3.5-super-vl:free", "z-ai/glm-5.3:free"}
)
ANSWER_SCHEMA = {
    "type": "object",
    "additionalProperties": False,
    "required": ["status", "value", "sources"],
    "properties": {
        "status": {
            "type": "string",
            "enum": ["supported", "missing", "conflict", "refused"],
        },
        "value": {"type": ["string", "null"]},
        "sources": {"type": "array", "items": {"type": "string"}},
    },
}


class FreeOpenRouter:
    def __init__(
        self,
        client: httpx.AsyncClient,
        key: SecretStr,
        model: str,
        catalog_ttl: float = 300.0,
    ):
        if model not in FREE_MODELS or not re.fullmatch(
            r"sk-or-[A-Za-z0-9_-]{16,256}", key.get_secret_value()
        ):
            raise ValueError("Invalid free model or key configuration")
        self.client = client
        self._key = key
        self.model = model
        self.verified = False
        self._catalog_ttl = catalog_ttl
        self._catalog_checked_at: float | None = None

    async def check_catalog(self) -> None:
        # A successful check is cached briefly: every source check calls this and
        # the public catalog changes slowly.
        if (
            self.verified
            and self._catalog_checked_at is not None
            and monotonic() - self._catalog_checked_at < self._catalog_ttl
        ):
            return
        self.verified = False
        self._catalog_checked_at = None
        response = await self.client.get(ROOT + "/models", follow_redirects=False)
        response.raise_for_status()
        try:
            [item] = [m for m in response.json()["data"] if m["id"] == self.model]
            pricing = item["pricing"]
            if (
                not {"prompt", "completion"} <= pricing.keys()
                or any(Decimal(str(v)) != 0 for v in pricing.values())
                or "structured_outputs" not in item["supported_parameters"]
            ):
                raise ValueError
        except (
            KeyError,
            TypeError,
            AttributeError,
            InvalidOperation,
            ValueError,
            RecursionError,
        ):
            raise ValueError("Free structured output is unavailable") from None
        self.verified = True
        self._catalog_checked_at = monotonic()

    async def generate(self, request: GenerationRequest) -> str:
        if (
            not self.verified
            or request.model != self.model
            or len(request.prompt) > 2048
            or request.max_output_tokens > 128
        ):
            raise ValueError("Request exceeds verified scope")
        body = {
            "model": self.model,
            "messages": [{"role": "user", "content": request.prompt}],
            "max_tokens": request.max_output_tokens,
            "temperature": 0,
            "provider": {
                "allow_fallbacks": False,
                "data_collection": "deny",
                "require_parameters": True,
                "max_price": {"prompt": 0, "completion": 0, "request": 0},
            },
            "response_format": {
                "type": "json_schema",
                "json_schema": {
                    "name": "source_check",
                    "strict": True,
                    "schema": ANSWER_SCHEMA,
                },
            },
        }
        raw = bytearray()
        async with self.client.stream(
            "POST",
            ROOT + "/chat/completions",
            headers={"Authorization": "Bearer " + self._key.get_secret_value()},
            json=body,
            follow_redirects=False,
        ) as response:
            response.raise_for_status()
            async for chunk in response.aiter_bytes():
                if len(raw) + len(chunk) > 65536:
                    raise ValueError("Oversized response")
                raw.extend(chunk)
        try:
            payload = json.loads(raw)
            [choice] = payload["choices"]
            message = choice["message"]
            if (
                payload["model"] != self.model
                or Decimal(str(payload["usage"]["cost"])) != 0
                or choice["finish_reason"] != "stop"
                or message.get("tool_calls")
                or message.get("refusal")
                or not isinstance(message["content"], str)
                or not 0 < len(message["content"]) <= 1024
            ):
                raise ValueError
            return message["content"]
        except (
            KeyError,
            TypeError,
            AttributeError,
            InvalidOperation,
            ValueError,
            RecursionError,
        ):
            raise ValueError("Invalid free provider response") from None
