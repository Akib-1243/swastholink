import asyncio

import pytest

from app.integrations.queue.client import InMemoryQueue
from app.workers.tasks import drain


def test_drain_stops_after_limit():
    queue = InMemoryQueue()
    for i in range(5):
        queue.enqueue(i)
    seen = []

    async def handler(item):
        seen.append(item)

    assert asyncio.run(drain(queue, handler, limit=2)) == 2
    assert seen == [0, 1]
    assert len(queue) == 3


def test_drain_stops_on_handler_error():
    queue = InMemoryQueue()
    queue.enqueue("bad")
    queue.enqueue("good")

    async def handler(item):
        raise RuntimeError("cancel")

    with pytest.raises(RuntimeError):
        asyncio.run(drain(queue, handler))
    assert len(queue) == 1
