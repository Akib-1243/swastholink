"""Bounded key/value memory for a single conversation; never shared across callers."""

MAX_ITEMS = 16
MAX_KEY = 64
MAX_VALUE = 200


class ConversationMemory:
    def __init__(self, limit: int = MAX_ITEMS) -> None:
        if not 1 <= limit <= MAX_ITEMS:
            raise ValueError("Invalid memory limit")
        self._limit = limit
        self._items: dict[str, str] = {}

    def remember(self, key: str, value: str) -> None:
        if not isinstance(key, str) or not 1 <= len(key) <= MAX_KEY:
            raise ValueError("Invalid memory key")
        if not isinstance(value, str) or len(value) > MAX_VALUE:
            raise ValueError("Invalid memory value")
        if key not in self._items and len(self._items) >= self._limit:
            self._items.pop(next(iter(self._items)))
        self._items[key] = value

    def recall(self, key: str) -> str | None:
        return self._items.get(key)

    def clear(self) -> None:
        self._items.clear()
