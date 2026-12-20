from app.features.retrieval.context.redaction import redact_text
from app.features.safety.privacy import redact


def test_safety_redact_masks_phone_and_email():
    out = redact("Call 01712345678 or a@b.com")
    assert "01712345678" not in out
    assert "a@b.com" not in out


def test_context_redact_masks_long_id():
    out = redact_text("patient id 123456789012 end")
    assert "123456789012" not in out
