FROM python:3.14-slim

COPY --from=ghcr.io/astral-sh/uv:0.10.0 /uv /usr/local/bin/uv
WORKDIR /app

ENV PYTHONDONTWRITEBYTECODE=1 \
    PYTHONUNBUFFERED=1 \
    UV_COMPILE_BYTECODE=1 \
    UV_LINK_MODE=copy

COPY services/ai/ ./
# Prefer the committed lockfile. Until one is generated, resolve from the
# constrained pyproject.toml so the service image remains buildable.
RUN if [ -f uv.lock ]; then \
      uv sync --locked --no-dev; \
    else \
      uv sync --no-dev; \
    fi \
    && useradd --create-home --uid 10001 appuser \
    && chown -R appuser:appuser /app

USER appuser
ENV PORT=8001
EXPOSE 8001
CMD ["sh", "-c", "exec /app/.venv/bin/uvicorn app.main:app --host 0.0.0.0 --port ${PORT:-8001}"]
