"""Bounded task-runner helpers backed by the in-process queue."""

from collections.abc import Awaitable, Callable
from typing import Any

from app.integrations.queue.client import InMemoryQueue


async def drain(
    queue: InMemoryQueue, handler: Callable[[Any], Awaitable[None]], limit: int = 10
) -> int:
    if not 1 <= limit <= 100:
        raise ValueError("Invalid drain limit")
    processed = 0
    while processed < limit:
        item = queue.dequeue()
        if item is None:
            break
        await handler(item)
        processed += 1
    return processed
