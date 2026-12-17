import { createClient } from "../src"
import { describe, expect, it } from "vitest"

describe("care delivery telehealth endpoints", () => {
  const CONSULTATION_ID = "00000000-0000-4000-8000-000000000021"
  const SESSION_ID = "00000000-0000-4000-8000-000000000022"

  it("creates a telehealth session", async () => {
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
          id: SESSION_ID,
          version: 1,
          consultationId: CONSULTATION_ID,
          providerKey: "livekit",
          status: "scheduled",
          recordingAllowed: false,
        })
      },
    })

    await client.careDelivery.telehealth.create({
      consultationId: CONSULTATION_ID,
      providerKey: "livekit",
      startsAt: "2026-12-20T10:00:00Z",
    })

    expect(requests).toEqual([
      {
        url: "https://example.test/api/v1/care-delivery/telehealth",
        method: "POST",
        body: JSON.stringify({
          consultationId: CONSULTATION_ID,
          providerKey: "livekit",
          startsAt: "2026-12-20T10:00:00Z",
        }),
      },
    ])
  })

  it("ends a telehealth session", async () => {
    const requests: Array<{ url: string; method?: string; body?: string }> = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        requests.push({
          url: String(url),
          method: init?.method,
          body: typeof init?.body === "string" ? init.body : undefined,
        })

        return Response.json({ id: SESSION_ID, version: 2, status: "ended" })
      },
    })

    await client.careDelivery.telehealth.end(SESSION_ID, 1)

    expect(requests).toEqual([
      {
        url: `https://example.test/api/v1/care-delivery/telehealth/${SESSION_ID}/end`,
        method: "POST",
        body: JSON.stringify({ version: 1 }),
      },
    ])
  })
})
