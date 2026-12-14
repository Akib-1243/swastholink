import pytest
from pydantic import ValidationError

from app.core.config import Settings


def test_invalid_concurrency():
    with pytest.raises(ValidationError):
        Settings(AI_MAX_CONCURRENCY=0)
