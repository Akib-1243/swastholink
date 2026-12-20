import { createClient } from "../src"
import { describe, expect, it } from "vitest"

/**
 * The Governance endpoints of the api-client.
 *
 * These calls carry a workspace record and the version it was read at, so the
 * server can refuse a change that would overwrite someone else's work.
 */
describe("governance endpoints", () => {
  const POLICY_ID = "00000000-0000-4000-8000-000000000001"
  const EVENT_ID = "00000000-0000-4000-8000-000000000002"
  const ACTION_ID = "00000000-0000-4000-8000-000000000003"
  const RISK_ID = "00000000-0000-4000-8000-000000000004"
  const INCIDENT_ID = "00000000-0000-4000-8000-000000000005"
  const COMPLAINT_ID = "00000000-0000-4000-8000-000000000006"
  const DISPUTE_ID = "00000000-0000-4000-8000-000000000007"

  it("approves and retires a policy", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        seen.push(`${init?.method ?? "GET"} ${String(url)}`)

        return Response.json({
          id: POLICY_ID,
          version: 2,
          status: "approved",
        })
      },
    })

    await client.governance.policies.approve(POLICY_ID, 1)
    await client.governance.policies.retire(POLICY_ID, 2)

    expect(seen).toEqual([
      `POST https://example.test/api/v1/governance/policies/${POLICY_ID}/approve`,
      `POST https://example.test/api/v1/governance/policies/${POLICY_ID}/retire`,
    ])
  })

  it("sends the version a policy change was read at", async () => {
    let body: unknown = null
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (_url, init) => {
        body = JSON.parse(String(init?.body))

        return Response.json({ id: POLICY_ID, version: 2, status: "approved" })
      },
    })

    await client.governance.policies.approve(POLICY_ID, 7)

    expect(body).toEqual({ version: 7 })
  })

  it("reviews and closes a quality event", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({ id: EVENT_ID, version: 2, status: "in_review" })
      },
    })

    await client.governance.qualityManagement.review(EVENT_ID, 1)
    await client.governance.qualityManagement.close(EVENT_ID, 2)

    expect(seen).toEqual([
      `https://example.test/api/v1/governance/quality-management/${EVENT_ID}/review`,
      `https://example.test/api/v1/governance/quality-management/${EVENT_ID}/close`,
    ])
  })

  it("completes, verifies and cancels a corrective action", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({ id: ACTION_ID, version: 2, status: "done" })
      },
    })

    await client.governance.qualityManagement.completeAction(ACTION_ID, 1)
    await client.governance.qualityManagement.verifyAction(ACTION_ID, 2)
    await client.governance.qualityManagement.cancelAction(ACTION_ID, 1)

    expect(seen).toEqual([
      `https://example.test/api/v1/governance/quality-management/actions/${ACTION_ID}/complete`,
      `https://example.test/api/v1/governance/quality-management/actions/${ACTION_ID}/verify`,
      `https://example.test/api/v1/governance/quality-management/actions/${ACTION_ID}/cancel`,
    ])
  })

  it("accepts, reduces and closes a risk", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({ id: RISK_ID, version: 2, status: "accepted" })
      },
    })

    await client.governance.riskManagement.accept(RISK_ID, 1)
    await client.governance.riskManagement.reduce(RISK_ID, 2)
    await client.governance.riskManagement.close(RISK_ID, 3)

    expect(seen).toEqual([
      `https://example.test/api/v1/governance/risk-management/${RISK_ID}/accept`,
      `https://example.test/api/v1/governance/risk-management/${RISK_ID}/reduce`,
      `https://example.test/api/v1/governance/risk-management/${RISK_ID}/close`,
    ])
  })

  it("contains and closes an incident", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({
          id: INCIDENT_ID,
          version: 2,
          status: "contained",
        })
      },
    })

    await client.governance.incidentManagement.contain(INCIDENT_ID, 1)
    await client.governance.incidentManagement.close(INCIDENT_ID, 2)

    expect(seen).toEqual([
      `https://example.test/api/v1/governance/incident-management/${INCIDENT_ID}/contain`,
      `https://example.test/api/v1/governance/incident-management/${INCIDENT_ID}/close`,
    ])
  })

  it("reviews, answers and closes a complaint", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({
          id: COMPLAINT_ID,
          version: 2,
          status: "in_review",
        })
      },
    })

    await client.governance.complaints.review(COMPLAINT_ID, 1)
    await client.governance.complaints.answer(COMPLAINT_ID, 2)
    await client.governance.complaints.close(COMPLAINT_ID, 3)

    expect(seen).toEqual([
      `https://example.test/api/v1/governance/complaints/${COMPLAINT_ID}/review`,
      `https://example.test/api/v1/governance/complaints/${COMPLAINT_ID}/answer`,
      `https://example.test/api/v1/governance/complaints/${COMPLAINT_ID}/close`,
    ])
  })

  it("reviews, resolves and rejects a dispute", async () => {
    const seen: string[] = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        seen.push(String(url))

        return Response.json({ id: DISPUTE_ID, version: 2, status: "resolved" })
      },
    })

    await client.governance.disputes.review(DISPUTE_ID, 1)
    await client.governance.disputes.resolve(
      DISPUTE_ID,
      2,
      "The charge is withdrawn."
    )
    await client.governance.disputes.reject(DISPUTE_ID, 1)

    expect(seen).toEqual([
      `https://example.test/api/v1/governance/disputes/${DISPUTE_ID}/review`,
      `https://example.test/api/v1/governance/disputes/${DISPUTE_ID}/resolve`,
      `https://example.test/api/v1/governance/disputes/${DISPUTE_ID}/reject`,
    ])
  })

  it("sends the resolution a settled dispute carries", async () => {
    let body: unknown = null
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (_url, init) => {
        body = JSON.parse(String(init?.body))

        return Response.json({ id: DISPUTE_ID, version: 2, status: "resolved" })
      },
    })

    await client.governance.disputes.resolve(
      DISPUTE_ID,
      3,
      "The charge is withdrawn."
    )

    expect(body).toEqual({ version: 3, resolution: "The charge is withdrawn." })
  })
})
