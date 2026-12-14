FROM python:3.14-slim

COPY --from=ghcr.io/astral-sh/uv:0.8.22 /uv /usr/local/bin/uv
WORKDIR /app

ENV PYTHONDONTWRITEBYTECODE=1 \
    PYTHONUNBUFFERED=1 \
    UV_LINK_MODE=copy \
    UV_PYTHON_DOWNLOADS=never

COPY services/ai/pyproject.toml services/ai/uv.lock ./
RUN uv sync --locked --no-dev --no-cache \
    && useradd --create-home --uid 10001 appuser

COPY services/ai/app/ ./app/
USER appuser
ENV PORT=8001
EXPOSE 8001
CMD ["sh", "-c", "exec /app/.venv/bin/uvicorn app.main:app --host 0.0.0.0 --port \"$PORT\" --workers 1 --no-access-log --no-proxy-headers --timeout-graceful-shutdown 25"]
