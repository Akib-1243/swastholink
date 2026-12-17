import math
from uuid import uuid4

import pytest

from app.api.v1.scenarios import PATHS
from app.core.config import Settings
from app.main import create_app

TOKEN = "synthetic-test-only-service-identity"
AUTH = {"Authorization": "Bearer " + TOKEN}
BODY = {"purpose": "synthetic_review", "fixture": "complete"}
pytestmark = pytest.mark.asyncio


@pytest.fixture
def service():
    return create_app(
        Settings(environment="testing", mode="synthetic", service_token=TOKEN)
    )


@pytest.mark.parametrize("path", PATHS.values())
async def test_private_only(client, path):
    path = "/v1" + path
    assert (await client.post(path, json=BODY)).status_code == 401
    assert (
        await client.post(path, json={**BODY, "prompt": "unexpected"}, headers=AUTH)
    ).status_code == 422
    assert (
        await client.post(path, json={**BODY, "purpose": "other"}, headers=AUTH)
    ).status_code == 422


@pytest.mark.parametrize(
    ("task", "expected"),
    [
        ("assistant", "A12"),
        ("explain_report", "Identifier printed"),
        ("agents", "assistant: A12"),
        ("clinical_intelligence", "clinician review"),
        ("operational_intelligence", "8 pending"),
        ("population_health", "60%"),
        ("knowledge", "Identifier printed"),
        ("retrieval", "Sample label: A12"),
        ("embeddings", "word counts"),
        ("documents", "3 lines"),
        ("summarization", "Review date: 2030"),
        ("classification", "Complete"),
        ("recommendations", "Verify all"),
        ("workflows", "classification: Complete"),
        ("safety", "human review"),
    ],
)
async def test_synthetic_results(client, task, expected):
    path = "/v1" + PATHS[task]
    response = await client.post(path, json=BODY, headers=AUTH)
    assert response.status_code == 200
    data = response.json()
    assert (
        data["task"] == task and data["mode"] == "synthetic" and data["review_required"]
    )
    assert data["request_id"] == response.headers["x-request-id"]
    assert expected in data["output"]
    assert all(r.startswith("synthetic:") for r in data["source_refs"])
    if task == "embeddings":
        assert math.isclose(math.hypot(*data["vector"]), 1)
    if task in ("workflows", "agents"):
        query = {"purpose": "synthetic_review", "execution_id": data["execution_id"]}
        result = await client.post("/v1/executions/status", headers=AUTH, json=query)
        assert result.json()["status"] == "awaiting_review"
        query["execution_id"] = str(uuid4())
        assert (
            await client.post("/v1/executions/status", headers=AUTH, json=query)
        ).status_code == 404
    blocked = await client.post(
        path, json={**BODY, "fixture": "untrusted"}, headers=AUTH
    )
    assert blocked.json()["status"] == "refused"


async def test_uncertain_values_withheld(client):
    for fixture, field, status in [
        ("incomplete", "Review date", "missing"),
        ("conflict", "Sample label", "conflict"),
    ]:
        response = await client.post(
            "/v1/assistant/messages",
            headers=AUTH,
            json={**BODY, "fixture": fixture, "field": field},
        )
        assert response.json()["status"] == status
        assert "A12" not in response.json()["output"]
