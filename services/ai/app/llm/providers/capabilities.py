"""Declared capabilities for one model adapter."""

from dataclasses import dataclass


@dataclass(frozen=True)
class Capabilities:
    model: str
    max_input_tokens: int
    max_output_tokens: int
    structured_output: bool = False

    def __post_init__(self) -> None:
        if not isinstance(self.model, str) or not 1 <= len(self.model) <= 200:
            raise ValueError("Invalid model name")
        if not 1 <= self.max_input_tokens <= 2_000_000:
            raise ValueError("Invalid input budget")
        if not 1 <= self.max_output_tokens <= 32768:
            raise ValueError("Invalid output budget")
