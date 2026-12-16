import { createBrowserClient } from "../src/browser"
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
        if (String(url).includes("/api/v1/discovery")) {
          expect(String(url)).toContain("q=a%26b")
          return Response.json({
            data: [],
            meta: { page: 1, perPage: 20, total: 0 },
          })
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
      data: [],
      meta: { page: 1, perPage: 20, total: 0 },
    })

    await expect(
      client.clinical.records.getById("rec_1")
    ).rejects.toBeInstanceOf(ApiError)
  })

  it("protects all browser mutations, coalesces token requests and never replays a failed mutation", async () => {
    let tokens = 0
    const seen: (string | null)[] = []
    const client = createBrowserClient("https://example.test", true, {
      fetcher: async (url, init) => {
        if (String(url).endsWith("/auth/csrf")) {
          tokens += 1
          return Response.json({ token: "token-" + tokens })
        }
        seen.push(new Headers(init?.headers).get("X-CSRF-TOKEN"))
        return new Response(null, { status: seen.length === 3 ? 419 : 204 })
      },
    })
    await Promise.all([
      client.transport.post("/api/v1/synthetic"),
      client.transport.delete("/api/v1/synthetic"),
    ])
    await expect(
      client.transport.put("/api/v1/synthetic")
    ).rejects.toMatchObject({ status: 419 })
    expect(seen).toEqual(["token-1", "token-1", "token-1"])
    await client.transport.patch("/api/v1/synthetic")
    expect(seen[3]).toBe("token-2")
  })

  it("accepts a caller-owned key for an explicit retry and generates independent keys for new operations", async () => {
    const keys: (string | null)[] = []
    const client = createBrowserClient("https://example.test", true, {
      fetcher: async (url, init) => {
        if (String(url).endsWith("/auth/csrf"))
          return Response.json({ token: "csrf" })
        keys.push(new Headers(init?.headers).get("Idempotency-Key"))
        return Response.json({ id: "synthetic" })
      },
    })
    const payload = { displayName: "Synthetic" }
    await client.platform.identity.enrollPatient(payload, "explicit-1")
    await client.platform.identity.enrollPatient(payload, "explicit-1")
    await client.platform.verification.approve("request-1")
    await client.platform.verification.approve("request-2")
    expect(keys.slice(0, 2)).toEqual(["explicit-1", "explicit-1"])
    expect(keys[2]).toMatch(/^[0-9a-f-]{36}$/)
    expect(keys[3]).not.toBe(keys[2])
  })

  it("lists notifications and marks one as read", async () => {
    const calls: string[] = []
    const client = createBrowserClient("https://example.test", true, {
      fetcher: async (url, init) => {
        const { pathname, search } = new URL(String(url))
        if (pathname.endsWith("/auth/csrf")) {
          return Response.json({ token: "token-1" })
        }
        calls.push(`${init?.method ?? "GET"} ${pathname}${search}`)
        return Response.json({})
      },
    })
    await client.sharedServices.notifications.list({ status: "unread" })
    await client.sharedServices.notifications.markRead("note-1")
    expect(calls).toEqual([
      "GET /api/v1/shared-services/notifications?status=unread&perPage=20",
      "POST /api/v1/shared-services/notifications/note-1/read",
    ])
  })
})
