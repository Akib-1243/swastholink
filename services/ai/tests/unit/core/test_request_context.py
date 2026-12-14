from uuid import UUID

import pytest

from app.core.request_context import request_id


@pytest.mark.parametrize("value", ["patient secret", "z" * 36, ""])
def test_invalid_correlation(value):
    correlation = UUID(request_id(value))
    assert str(correlation) != value
    assert correlation.version == 4
