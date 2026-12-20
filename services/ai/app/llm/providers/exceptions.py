"""Provider failure types that the service maps to structured errors."""


class ProviderError(RuntimeError):
    """Base error for a failed provider call."""


class ProviderUnavailable(ProviderError):
    """The provider could not be reached or is not configured."""


class ProviderTimeout(ProviderError):
    """The provider did not answer within the deadline."""


class ProviderRefused(ProviderError):
    """The provider refused the request or returned invalid output."""
