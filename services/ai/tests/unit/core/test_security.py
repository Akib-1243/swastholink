from app.core import security


def test_authenticated_compares_exact_bearer():
    assert security.authenticated("Bearer abc123", "abc123")
    assert not security.authenticated("Bearer wrong", "abc123")
    assert not security.authenticated("abc123", "abc123")


def test_authenticated_rejects_empty_token():
    assert not security.authenticated("Bearer ", "")
