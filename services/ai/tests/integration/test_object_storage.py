import pytest

from app.integrations.object_storage.client import validate_key


def test_valid_key():
    assert validate_key("synthetic/report-1.png") == "synthetic/report-1.png"


@pytest.mark.parametrize(
    "key", ["", "/abs/path", "a/../b", "a//b", "bad key", "x" * 201]
)
def test_invalid_keys_rejected(key):
    with pytest.raises(ValueError):
        validate_key(key)
