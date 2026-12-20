"""Errors raised by the bounded business API client."""


class BusinessApiError(RuntimeError):
    """Base error for a failed business API call."""


class BusinessApiUnavailable(BusinessApiError):
    """The business API could not be reached."""


class BusinessApiRejected(BusinessApiError):
    """The business API rejected the request or returned an invalid response."""
