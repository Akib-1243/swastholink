"""Bounded in-process TTL cache. No Redis driver exists in the locked environment."""

from time import monotonic


class TTLCache:
    def __init__(self, max_items: int = 256, ttl: float = 60.0) -> None:
        if not 1 <= max_items <= 1024 or not 0 < ttl <= 3600:
            raise ValueError("Invalid cache configuration")
        self._max_items = max_items
        self._ttl = ttl
        self._items: dict[str, tuple[float, str]] = {}

    def get(self, key: str) -> str | None:
        entry = self._items.get(key)
        if entry is None:
            return None
        expires, value = entry
        if expires <= monotonic():
            del self._items[key]
            return None
        return value

    def set(self, key: str, value: str) -> None:
        if not isinstance(key, str) or not 1 <= len(key) <= 200:
            raise ValueError("Invalid cache key")
        if not isinstance(value, str) or len(value) > 20000:
            raise ValueError("Invalid cache value")
        if key not in self._items and len(self._items) >= self._max_items:
            self._items.pop(next(iter(self._items)))
        self._items[key] = (monotonic() + self._ttl, value)

    def delete(self, key: str) -> None:
        self._items.pop(key, None)

    def __len__(self) -> int:
        return len(self._items)
