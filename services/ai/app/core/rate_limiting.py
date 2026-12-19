"""In-process fixed-window rate limiter for the single-worker service.

State lives in one worker's memory, like the execution slots and the synthetic
run registry, and is lost on restart. It bounds how many requests one caller
can make per minute so a single caller cannot spend the service's whole
processing budget.
"""

from dataclasses import dataclass
from hashlib import sha256
from time import monotonic


@dataclass(slots=True)
class _Window:
    started: float
    count: int


def caller_key(authorization: str | None, host: str | None) -> str:
    """One bucket per presented credential, or per peer address when unauthenticated."""
    if authorization:
        return "token:" + sha256(authorization.encode()).hexdigest()
    return "host:" + (host or "unknown")


class RateLimiter:
    def __init__(self, limit: int, window_seconds: float = 60.0, max_keys: int = 1024) -> None:
        if limit < 1 or window_seconds <= 0 or max_keys < 1:
            raise ValueError("Invalid rate limit configuration")
        self.limit = limit
        self.window_seconds = window_seconds
        self.max_keys = max_keys
        self._windows: dict[str, _Window] = {}

    def allow(self, key: str, now: float | None = None) -> bool:
        moment = monotonic() if now is None else now
        window = self._windows.get(key)
        if window is None or moment - window.started >= self.window_seconds:
            if key not in self._windows and len(self._windows) >= self.max_keys:
                self._purge(moment)
            self._windows[key] = _Window(moment, 1)
            return True
        window.count += 1
        return window.count <= self.limit

    def _purge(self, moment: float) -> None:
        for key in [k for k, w in self._windows.items() if moment - w.started >= self.window_seconds]:
            del self._windows[key]
        if len(self._windows) >= self.max_keys:
            # Still full of live windows: forget the oldest rather than grow without bound.
            oldest = min(self._windows, key=lambda k: self._windows[k].started)
            del self._windows[oldest]
