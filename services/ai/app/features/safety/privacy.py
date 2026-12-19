import re

EMAIL = re.compile(r"[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}")
PHONE = re.compile(r"(?<!\d)(?:\+?880|0)1[3-9]\d{8}(?!\d)")
LONG_NUMBER = re.compile(r"(?<!\d)\d{10,17}(?!\d)")


def redact(text: str) -> str:
    """Mask e-mail addresses, Bangladeshi mobile numbers and long ID-like digit runs."""
    text = EMAIL.sub("[redacted:email]", text)
    text = PHONE.sub("[redacted:phone]", text)
    return LONG_NUMBER.sub("[redacted:id]", text)
