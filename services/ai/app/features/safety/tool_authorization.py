def require_tool_permission(tool: str, allowed_tools: frozenset[str]) -> None:
    # Caller must supply a trusted policy, never model-generated permissions.
    if not tool or tool not in allowed_tools:
        raise PermissionError("Tool not permitted")
