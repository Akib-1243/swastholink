"""Bounded in-process FIFO queue for short-lived asynchronous work."""

from collections import deque
from typing import Any

MAX_ITEMS = 256


class InMemoryQueue:
    def __init__(self, limit: int = MAX_ITEMS) -> None:
        if not 1 <= limit <= MAX_ITEMS:
            raise ValueError("Invalid queue limit")
        self._limit = limit
        self._items: deque[Any] = deque()

    def enqueue(self, item: Any) -> None:
        if len(self._items) >= self._limit:
            raise ValueError("Queue is full")
        self._items.append(item)

    def dequeue(self) -> Any | None:
        return self._items.popleft() if self._items else None

    def __len__(self) -> int:
        return len(self._items)
