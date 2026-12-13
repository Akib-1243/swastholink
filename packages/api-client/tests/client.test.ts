import { describe, expect, it } from "vitest"
import { ApiError, createClient, parseApplicationOrigin } from "../src"

describe("@swastholink/api-client", () => {
  it("rejects invalid or insecure origins", () => {
    expect(() => parseApplicationOrigin("https://example.test/path")).toThrow()
    expect(() => parseApplicationOrigin("http://example.test", true)).toThrow()
    expect(parseApplicationOrigin("https://example.test", true)).toBe(
      "https://example.test"
    )
  })

  it("calls health endpoint without credentials and validates response", async () => {
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url, init) => {
        expect(url).toBe("https://example.test/api/v1/health")
        expect(init?.credentials).toBe("omit")
        return Response.json({ status: "ok" })
      },
    })
    await expect(client.health()).resolves.toEqual({ status: "ok" })
  })

  it("encodes discovery queries and maps ProblemDetails to ApiError", async () => {
    const client = createClient({
      baseUrl: "https://example.test",
      fetcher: async (url) => {
        if (String(url).includes("demo/discovery")) {
          expect(String(url)).toContain("q=a%26b")
          return Response.json({ mode: "synthetic", items: [] })
        }
        return Response.json(
          {
            type: "about:blank",
            title: "Not Found",
            status: 404,
            request_id: "req_123",
          },
          {
            status: 404,
            headers: { "Content-Type": "application/problem+json" },
          }
        )
      },
    })

    await expect(client.discovery({ q: "a&b" })).resolves.toEqual({
      mode: "synthetic",
      items: [],
    })

    await expect(
      client.clinical.records.getById("rec_1")
    ).rejects.toBeInstanceOf(ApiError)
  })
})
