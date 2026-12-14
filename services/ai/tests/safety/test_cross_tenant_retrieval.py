import pytest

from app.features.retrieval.access_filter import require_retrieval_access


def test_unverified_context_denied():
    with pytest.raises(PermissionError):
        require_retrieval_access()
