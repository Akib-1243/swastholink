import { createClient } from "../src"
import { describe, expect, it } from "vitest"

describe("personal health family endpoints", () => {
  const RELATIONSHIP_ID = "00000000-0000-4000-8000-000000000042"
  const MEMBER_ID = "00000000-0000-4000-8000-000000000077"

  it("lists the patient's relationships", async () => {
    const requests: Array<{ url: string; method?: string }> = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        requests.push({ url: String(url), method: init?.method })

        return Response.json({ data: [] })
      },
    })

    await client.personalHealth.family.listRelationships()

    expect(requests).toEqual([
      {
        url: "https://example.test/api/v1/patient-relationships?perPage=20",
        method: "GET",
      },
    ])
  })

  it("filters the relationships by status", async () => {
    const requests: Array<{ url: string }> = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        requests.push({ url: String(url) })

        return Response.json({ data: [] })
      },
    })

    await client.personalHealth.family.listRelationships({ status: "declined" })

    expect(requests).toEqual([
      {
        url: "https://example.test/api/v1/patient-relationships?status=declined&perPage=20",
      },
    ])
  })

  it("accepts a relationship invitation", async () => {
    const requests: Array<{ url: string; method?: string; body?: string }> = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        requests.push({
          url: String(url),
          method: init?.method,
          body: typeof init?.body === "string" ? init.body : undefined,
        })

        return Response.json({
          id: RELATIONSHIP_ID,
          version: 2,
          status: "accepted",
        })
      },
    })

    await client.personalHealth.family.acceptRelationshipInvitation(
      RELATIONSHIP_ID,
      {
        version: 1,
      }
    )

    expect(requests).toEqual([
      {
        url: `https://example.test/api/v1/patient-relationships/${RELATIONSHIP_ID}/accept`,
        method: "POST",
        body: JSON.stringify({ version: 1 }),
      },
    ])
  })

  it("declines a relationship invitation", async () => {
    const requests: Array<{ url: string; method?: string; body?: string }> = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        requests.push({
          url: String(url),
          method: init?.method,
          body: typeof init?.body === "string" ? init.body : undefined,
        })

        return Response.json({
          id: RELATIONSHIP_ID,
          version: 2,
          status: "declined",
        })
      },
    })

    await client.personalHealth.family.declineRelationshipInvitation(
      RELATIONSHIP_ID,
      {
        version: 1,
      }
    )

    expect(requests).toEqual([
      {
        url: `https://example.test/api/v1/patient-relationships/${RELATIONSHIP_ID}/decline`,
        method: "POST",
        body: JSON.stringify({ version: 1 }),
      },
    ])
  })

  it("withdraws a relationship with the version the patient read", async () => {
    const requests: Array<{ url: string; method?: string; body?: string }> = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        requests.push({
          url: String(url),
          method: init?.method,
          body: typeof init?.body === "string" ? init.body : undefined,
        })

        return Response.json({
          id: RELATIONSHIP_ID,
          version: 2,
          status: "revoked",
        })
      },
    })

    await client.personalHealth.family.revokeRelationship(RELATIONSHIP_ID, {
      version: 1,
    })

    expect(requests).toEqual([
      {
        url: `https://example.test/api/v1/patient-relationships/${RELATIONSHIP_ID}/revoke`,
        method: "POST",
        body: JSON.stringify({ version: 1 }),
      },
    ])
  })

  it("withdraws a legacy relationship without a version", async () => {
    const requests: Array<{ url: string; method?: string; body?: string }> = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        requests.push({
          url: String(url),
          method: init?.method,
          body: typeof init?.body === "string" ? init.body : undefined,
        })

        return Response.json({
          id: RELATIONSHIP_ID,
          version: 2,
          status: "legacy",
        })
      },
    })

    await client.personalHealth.family.revokeRelationship(RELATIONSHIP_ID)

    expect(requests).toEqual([
      {
        url: `https://example.test/api/v1/patient-relationships/${RELATIONSHIP_ID}/revoke`,
        method: "POST",
        body: JSON.stringify({}),
      },
    ])
  })

  it("refuses an invitation identifier that is not an identifier", async () => {
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async () => Response.json({}),
    })

    expect(() =>
      client.personalHealth.family.acceptRelationshipInvitation("../../admin", {
        version: 1,
      })
    ).toThrow("Invalid identifier")
  })

  it("lists and adds the patient's family members", async () => {
    const requests: Array<{ url: string; method?: string; body?: string }> = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        requests.push({
          url: String(url),
          method: init?.method,
          body: typeof init?.body === "string" ? init.body : undefined,
        })

        return Response.json({ id: MEMBER_ID, data: [] })
      },
    })

    await client.personalHealth.family.listMembers()
    await client.personalHealth.family.createMember({
      displayName: "Nana Roy",
      relationshipType: "guardian",
    })

    expect(requests).toEqual([
      {
        url: "https://example.test/api/v1/family-members?perPage=20",
        method: "GET",
        body: undefined,
      },
      {
        url: "https://example.test/api/v1/family-members",
        method: "POST",
        body: JSON.stringify({
          displayName: "Nana Roy",
          relationshipType: "guardian",
        }),
      },
    ])
  })
})
