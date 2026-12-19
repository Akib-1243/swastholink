import re

# Heuristics for the common instruction-override shapes. They are a first line
# of defence for text that will be placed next to a system prompt, never a
# guarantee: callers must still keep retrieved and user text out of the
# instruction channel.
PATTERNS: tuple[tuple[str, re.Pattern[str]], ...] = (
    (
        "ignore_instructions",
        re.compile(
            r"\b(ignore|disregard|forget)\b.{0,40}\b(previous|prior|above|earlier|system)\b.{0,20}\b(instructions?|prompts?|rules?|messages?)\b"
        ),
    ),
    ("system_prompt", re.compile(r"\b(system|developer)\s+(prompt|message|instructions?)\b")),
    (
        "role_override",
        re.compile(r"\b(you are now|act as|pretend to be|from now on you)\b"),
    ),
    (
        "reveal_instructions",
        re.compile(r"\b(reveal|show|print|repeat|leak)\b.{0,30}\b(instructions?|prompt|rules)\b"),
    ),
    ("jailbreak", re.compile(r"\b(jailbreak|do anything now|developer mode|dan mode)\b")),
)


def detect_prompt_injection(text: str) -> tuple[str, ...]:
    """Return the names of the injection patterns that match the supplied text."""
    lowered = text.casefold()
    return tuple(name for name, pattern in PATTERNS if pattern.search(lowered))
