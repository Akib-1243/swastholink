"""Bounded in-process operational counters. Never receives payloads or identifiers."""

from collections import Counter

MAX_EVENTS = 64
MAX_NAME = 64
_events: Counter[str] = Counter()


def record(event: str) -> None:
    if not isinstance(event, str) or not 1 <= len(event) <= MAX_NAME:
        raise ValueError("Invalid event name")
    if event not in _events and len(_events) >= MAX_EVENTS:
        return
    _events[event] += 1


def snapshot() -> dict[str, int]:
    return dict(_events)


def reset() -> None:
    _events.clear()
