import pytest

from app.features.retrieval.access_filter import require_retrieval_access
from app.features.retrieval.context.authorization import AuthorizationUnavailable


def test_retrieval_denies_until_authorization_protocol_exists():
    with pytest.raises(AuthorizationUnavailable):
        require_retrieval_access()
