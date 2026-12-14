from uuid import UUID

from app.core.request_context import request_id


def test_invalid_correlation():
    assert str(UUID(request_id("patient secret"))) != "patient secret"
