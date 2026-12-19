import pytest

from app.core.rate_limiting import RateLimiter, caller_key


def test_limiter_allows_up_to_the_limit_per_window():
    limiter = RateLimiter(limit=2, window_seconds=60)
    assert limiter.allow("token:a", now=0.0) is True
    assert limiter.allow("token:a", now=1.0) is True
    assert limiter.allow("token:a", now=2.0) is False
    # A different caller has its own window.
    assert limiter.allow("token:b", now=2.0) is True


def test_limiter_resets_after_the_window():
    limiter = RateLimiter(limit=1, window_seconds=10)
    assert limiter.allow("token:a", now=0.0) is True
    assert limiter.allow("token:a", now=5.0) is False
    assert limiter.allow("token:a", now=10.0) is True


def test_limiter_state_stays_bounded():
    limiter = RateLimiter(limit=5, window_seconds=60, max_keys=2)
    assert limiter.allow("k1", now=0.0)
    assert limiter.allow("k2", now=1.0)
    assert limiter.allow("k3", now=2.0)
    assert len(limiter._windows) == 2


def test_invalid_configuration_is_refused():
    with pytest.raises(ValueError):
        RateLimiter(limit=0)


def test_caller_key_uses_distinct_buckets():
    assert caller_key("Bearer a", "10.0.0.1") != caller_key("Bearer b", "10.0.0.1")
    assert caller_key(None, "10.0.0.1") == caller_key(None, "10.0.0.1")
    assert caller_key("Bearer a", None) != caller_key(None, None)
    # The raw credential never appears in the key.
    assert "Bearer a" not in caller_key("Bearer a", None)
