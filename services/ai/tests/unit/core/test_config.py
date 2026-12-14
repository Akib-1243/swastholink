import pytest
from pydantic import ValidationError

from app.core.config import Settings


@pytest.mark.parametrize(
    "values",
    [
        {"AI_MAX_CONCURRENCY": 0},
        {"AI_MAX_CONCURRENCY": 3},
        {"AI_REQUEST_TIMEOUT": 21},
        {"AI_PROVIDER_TIMEOUT": 16},
        {"AI_REQUEST_TIMEOUT": 10, "AI_PROVIDER_TIMEOUT": 10},
        {"AI_PROVIDER_TIMEOUT": 2, "AI_CONNECT_TIMEOUT": 3},
        {"AI_CONNECT_TIMEOUT": 4},
        {"AI_MODE": "live"},
        {"AI_MODE": "synthetic", "AI_SERVICE_TOKEN": "sensitive"},
        {"AI_MODE": "synthetic", "AI_SERVICE_TOKEN": " " * 32},
        {"AI_MODE": "synthetic", "AI_SERVICE_TOKEN": "x" * 32 + "\n"},
    ],
)
def test_invalid_configuration(values):
    with pytest.raises(ValidationError) as error:
        Settings(**values)
    assert "sensitive" not in str(error.value)


def test_token_is_not_serialized():
    token = "unit-test" * 4
    settings = Settings(environment="testing", mode="synthetic", service_token=token)
    assert token not in repr(settings)
    assert token not in settings.model_dump_json()
