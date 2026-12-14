from dataclasses import dataclass


@dataclass(frozen=True)
class Chunk:
    start: int
    end: int
    text: str

def chunk_text(text: str, size: int, overlap: int = 0) -> list[Chunk]:
    if not 0 <= overlap < size or size > 100000 or len(text) > 1000000:
        raise ValueError("Invalid chunk bounds")
    result = []
    for start in range(0, len(text), size - overlap):
        end = min(start + size, len(text))
        result.append(Chunk(start, end, text[start:end]))
        if end == len(text):
            break
    return result
