from app.features.retrieval.context.authorization import require_authorized_context


def require_retrieval_access() -> None:
    # Deny until authoritative scope and consent can be verified.
    require_authorized_context()
