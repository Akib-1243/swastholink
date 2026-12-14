import pytest

from app.features.safety.tool_authorization import require_tool_permission


def test_tool_policy():
    require_tool_permission("read", frozenset({"read"}))
    with pytest.raises(PermissionError):
        require_tool_permission("write", frozenset({"read"}))
