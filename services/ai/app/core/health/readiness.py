"""Readiness rule shared by the health router and the lifecycle checks."""

from typing import Any


def is_ready(state: Any) -> bool:
    """True only when the HTTP client, execution slots and adapter are initialized."""
    client = getattr(state, "http", None)
    if client is None or client.is_closed:
        return False
    if getattr(state, "execution_slots", None) is None:
        return False
    settings = getattr(state, "settings", None)
    if settings is not None and settings.mode == "synthetic":
        if getattr(state, "provider", None) is None:
            return False
    return True
