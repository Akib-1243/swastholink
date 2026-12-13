# No authoritative Laravel authorization protocol is implemented yet.
class AuthorizationUnavailable(PermissionError):
    pass

def require_authorized_context() -> None:
    raise AuthorizationUnavailable("Verified authorization unavailable")
