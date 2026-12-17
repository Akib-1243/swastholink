import { createClient } from "../src"
import { describe, expect, it } from "vitest"

describe("clinical decision support endpoints", () => {
  const REVIEW_ID = "00000000-0000-4000-8000-000000000011"

  it("accepts a clinical decision review", async () => {
    const requests: Array<{ url: string; method?: string; body?: string }> = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        requests.push({
          url: String(url),
          method: init?.method,
          body: typeof init?.body === "string" ? init.body : undefined,
        })

        return Response.json({ id: REVIEW_ID, version: 2, status: "accepted" })
      },
    })

    await client.clinical.decisionSupport.accept(REVIEW_ID, {
      version: 1,
      decisionReason: "Clinically appropriate.",
    })

    expect(requests).toEqual([
      {
        url: `https://example.test/api/v1/clinical/clinical-decision-support/${REVIEW_ID}/accept`,
        method: "POST",
        body: JSON.stringify({
          version: 1,
          decisionReason: "Clinically appropriate.",
        }),
      },
    ])
  })

  it("rejects a clinical decision review with a required reason", async () => {
    const requests: Array<{ url: string; method?: string; body?: string }> = []
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        requests.push({
          url: String(url),
          method: init?.method,
          body: typeof init?.body === "string" ? init.body : undefined,
        })

        return Response.json({ id: REVIEW_ID, version: 2, status: "rejected" })
      },
    })

    await client.clinical.decisionSupport.reject(REVIEW_ID, {
      version: 1,
      decisionReason: "Contraindicated for this patient.",
    })

    expect(requests).toEqual([
      {
        url: `https://example.test/api/v1/clinical/clinical-decision-support/${REVIEW_ID}/reject`,
        method: "POST",
        body: JSON.stringify({
          version: 1,
          decisionReason: "Contraindicated for this patient.",
        }),
      },
    ])
  })
})
