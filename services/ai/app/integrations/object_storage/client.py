"""Bounded object-key rules for private AI artifacts. No storage credentials live here."""

from typing import Protocol


class ObjectStore(Protocol):
    async def put(self, key: str, data: bytes) -> None: ...
    async def get(self, key: str) -> bytes | None: ...
    async def delete(self, key: str) -> None: ...


def validate_key(key: str) -> str:
    if not isinstance(key, str) or not 1 <= len(key) <= 200:
        raise ValueError("Invalid object key")
    if key.startswith("/") or ".." in key.split("/") or "//" in key:
        raise ValueError("Invalid object key")
    if any(not (ch.isalnum() or ch in "-_./") for ch in key):
        raise ValueError("Invalid object key")
    return key
