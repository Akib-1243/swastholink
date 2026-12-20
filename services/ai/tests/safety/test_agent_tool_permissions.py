import pytest

from app.features.safety.tool_authorization import require_tool_permission


def test_allowed_tool_passes():
    require_tool_permission("retrieval", frozenset({"retrieval", "assistant"}))


def test_unknown_tool_is_refused():
    with pytest.raises(PermissionError):
        require_tool_permission("shell", frozenset({"retrieval", "assistant"}))


def test_empty_tool_is_refused():
    with pytest.raises(PermissionError):
        require_tool_permission("", frozenset({"retrieval"}))
