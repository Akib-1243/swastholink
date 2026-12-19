import re
from collections.abc import Sequence

_SENTENCE = re.compile(r"[^.!?\n]+[.!?]?")
_WORD = re.compile(r"[a-z0-9]{4,}")
STOPWORDS = frozenset(
    {
        "about",
        "after",
        "also",
        "because",
        "been",
        "before",
        "being",
        "between",
        "could",
        "does",
        "from",
        "have",
        "having",
        "into",
        "more",
        "most",
        "must",
        "only",
        "other",
        "over",
        "should",
        "some",
        "such",
        "than",
        "that",
        "their",
        "them",
        "then",
        "there",
        "these",
        "they",
        "this",
        "those",
        "very",
        "what",
        "when",
        "where",
        "which",
        "while",
        "with",
        "would",
        "your",
    }
)


def _words(text: str) -> set[str]:
    return {word for word in _WORD.findall(text.casefold()) if word not in STOPWORDS}


def unsupported_sentences(answer: str, sources: Sequence[str]) -> tuple[str, ...]:
    """Sentences of the answer that share no content word with any supplied source.

    A lexical overlap check, not proof of entailment: a sentence that passes can
    still misstate its source. It only flags sentences the sources never mention.
    """
    source_words: set[str] = set()
    for source in sources:
        source_words |= _words(source)
    unsupported = []
    for sentence in _SENTENCE.findall(answer):
        words = _words(sentence)
        if words and not (words & source_words):
            unsupported.append(sentence.strip())
    return tuple(unsupported)
