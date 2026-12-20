"""Bounded JSON client for the Laravel business API using the caller's own token."""

from typing import Any

import httpx

from app.integrations.business_api.exceptions import BusinessApiRejected, BusinessApiUnavailable

MAX_RESPONSE_BYTES = 256 * 1024


class BusinessApiClient:
    def __init__(self, client: httpx.AsyncClient, base_url: str, token: str) -> None:
        if not base_url.startswith(("http://", "https://")) or not token or len(token) > 512:
            raise ValueError("Invalid business API configuration")
        self._client = client
        self._base_url = base_url.rstrip("/")
        self._token = token

    async def get(self, path: str, params: dict[str, str] | None = None) -> Any:
        return await self._request("GET", path, params=params)

    async def post(self, path: str, payload: dict[str, Any]) -> Any:
        return await self._request("POST", path, json=payload)

    async def _request(self, method: str, path: str, **kwargs: Any) -> Any:
        if not path.startswith("/api/v1/") or ".." in path:
            raise ValueError("Invalid API path")
        try:
            response = await self._client.request(
                method,
                self._base_url + path,
                headers={
                    "Authorization": "Bearer " + self._token,
                    "Accept": "application/json",
                },
                follow_redirects=False,
                **kwargs,
            )
        except httpx.HTTPError as exc:
            raise BusinessApiUnavailable("Business API unavailable") from exc
        if len(response.content) > MAX_RESPONSE_BYTES:
            raise BusinessApiRejected("Response too large")
        if response.status_code >= 400:
            raise BusinessApiRejected(
                f"Business API rejected the request with status {response.status_code}"
            )
        return response.json()
