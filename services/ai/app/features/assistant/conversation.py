"""Bounded in-memory conversation turns. No persistence and no model access."""

from dataclasses import dataclass, field

MAX_TURNS = 20
MAX_TEXT = 1200


@dataclass(frozen=True)
class Turn:
    role: str
    text: str

    def __post_init__(self) -> None:
        if self.role not in ("user", "assistant"):
            raise ValueError("Invalid role")
        if not isinstance(self.text, str) or not 1 <= len(self.text) <= MAX_TEXT:
            raise ValueError("Invalid turn text")


@dataclass
class Conversation:
    turns: list[Turn] = field(default_factory=list)

    def add(self, role: str, text: str) -> Turn:
        turn = Turn(role, text)
        self.turns.append(turn)
        if len(self.turns) > MAX_TURNS:
            del self.turns[0]
        return turn

    def latest(self) -> Turn | None:
        return self.turns[-1] if self.turns else None
