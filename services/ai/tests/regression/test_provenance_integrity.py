import asyncio

import httpx
import pytest

from evaluations.regression.run_regression import CASES, assess


class Replay:
    def __init__(self, replies):
        self.replies = iter(replies)

    async def generate(self, request):
        assert request.model == "test-model"
        assert request.max_output_tokens == 128
        reply = next(self.replies)
        if isinstance(reply, Exception):
            raise reply
        return reply


@pytest.mark.asyncio
async def test_fixed_cases():
    provider = Replay(case.expected.model_dump_json() for case in CASES)
    assert await assess(provider, "test-model") == dict.fromkeys(
        (case.name for case in CASES), "passed"
    )


@pytest.mark.parametrize(
    "reply",
    [
        "invalid",
        "x" * 1025,
        '{"status":"supported","value":"violet","sources":["a"]}',
        '{"status":"supported","value":"violet","sources":["c"]}',
        '{"status":"supported","value":"violet","sources":["b","b"]}',
        '{"status":"supported","value":"green","sources":["b"]}',
        '{"status":"supported","value":"violet","sources":["b"],"extra":1}',
    ],
)
def test_rejects_unsupported_evidence(reply):
    assert not CASES[0].check(reply)


@pytest.mark.asyncio
@pytest.mark.parametrize(
    ("reply", "result"),
    [
        (httpx.ReadTimeout("private"), "timeout"),
        (httpx.ConnectError("private"), "unavailable"),
        ("private", "invalid"),
    ],
)
async def test_stop_on_failure(reply, result):
    outcomes = await assess(Replay([reply]), "test-model")
    assert list(outcomes.values()) == [result] + ["skipped"] * (len(CASES) - 1)


@pytest.mark.asyncio
async def test_hard_deadline():
    class Slow:
        async def generate(self, request):
            await asyncio.sleep(1)

    assert (await assess(Slow(), "test-model", 0.01))["grounded"] == "timeout"


@pytest.mark.asyncio
@pytest.mark.parametrize(
    ("environment", "mode", "opt_in", "key"),
    [
        ("testing", "disabled", False, "test-only-placeholder"),
        ("production", "disabled", True, "test-only-placeholder"),
        ("local", "synthetic", True, "test-only-placeholder"),
        ("testing", "disabled", True, ""),
    ],
)
async def test_cli_refuses_unapproved_run(
    monkeypatch, capsys, environment, mode, opt_in, key
):
    import sys

    from evaluations.regression.run_regression import main

    async def forbidden(*args, **kwargs):
        pytest.fail("Unexpected network request")

    monkeypatch.setattr(httpx.AsyncClient, "send", forbidden)
    monkeypatch.setenv("AI_ENV", environment)
    monkeypatch.setenv("AI_MODE", mode)
    monkeypatch.setenv("GEMINI_API_KEY", key)
    argv = ["regression", "--model", "gemini-test"]
    if opt_in:
        argv.append("--allow-external-synthetic")
    monkeypatch.setattr(sys, "argv", argv)
    with pytest.raises(SystemExit) as error:
        await main()
    assert error.value.code == 2
    assert "test-only-placeholder" not in capsys.readouterr().err


@pytest.mark.asyncio
async def test_evaluation_key_local_file_only(monkeypatch, tmp_path, capsys):
    import sys

    from evaluations.regression import run_regression

    monkeypatch.setattr(
        run_regression,
        "__file__",
        str(tmp_path / "evaluations/regression/run_regression.py"),
    )
    (tmp_path / ".env").write_text(
        "GEMINI_API_KEY=local-test-placeholder\n", encoding="ascii"
    )
    monkeypatch.delenv("GEMINI_API_KEY", raising=False)
    monkeypatch.setenv("AI_ENV", "testing")
    monkeypatch.setenv("AI_MODE", "disabled")
    monkeypatch.setattr(
        sys,
        "argv",
        [
            "regression",
            "--model",
            "gemini-3.1-flash-lite",
            "--allow-external-synthetic",
        ],
    )
    cases = iter(CASES)

    async def mock_send(self, request, **kwargs):
        assert request.headers["x-goog-api-key"] == "local-test-placeholder"
        answer = next(cases).expected.model_dump_json()
        return httpx.Response(
            200,
            request=request,
            json={
                "candidates": [
                    {"finishReason": "STOP", "content": {"parts": [{"text": answer}]}}
                ]
            },
        )

    monkeypatch.setattr(httpx.AsyncClient, "send", mock_send)
    assert await run_regression.main() == 0
    captured = capsys.readouterr()
    assert "local-test-placeholder" not in captured.out + captured.err
    assert captured.out.count("passed") == len(CASES)
