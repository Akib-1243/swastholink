import { afterEach, describe, expect, it, vi } from "vitest"
import {
  acceptsGatewayRequest,
  getSession,
  serverRequestContext,
} from "../src/server"

vi.mock("server-only", () => ({}))
afterEach(() => {
  vi.unstubAllGlobals()
})

const apiUrl = "https://api.example.test"
const session = {
  sessionId: "synthetic-handle",
  identity: {
    id: "1",
    name: "Synthetic",
    email: "test@example.test",
    emailVerified: false,
    status: "active",
  },
  expiresAt: "2099-01-01T00:00:00Z",
  participations: [],
  memberships: ["a", "b"].map((id) => ({
    id,
    workspaceId: id,
    workspaceName: id,
    organizationId: null,
    status: "active",
    roles: ["clinician"],
  })),
  capabilities: [
    { code: "provider.enter", scope: "workspace", workspaceId: "a" },
    { code: "account.read", scope: "platform" },
  ],
}

describe("gateway and server session", () => {
  it("fails closed for missing, incorrect or malformed gateway credentials", () => {
    expect(acceptsGatewayRequest(null, "false", undefined)).toBe(true)
    expect(acceptsGatewayRequest(null, "true", undefined)).toBe(false)
    expect(acceptsGatewayRequest("wrong", "true", "right")).toBe(false)
    expect(acceptsGatewayRequest("right", "yes", "right")).toBe(false)
    expect(acceptsGatewayRequest("right", "true", "right")).toBe(true)
    expect(() =>
      serverRequestContext({ apiUrl, requireGateway: "true" })
    ).toThrow()
    expect(() =>
      serverRequestContext({ apiUrl: "http://localhost.example.test" })
    ).toThrow()
  })

  it("isolates concurrent cookies and preserves workspace scope", async () => {
    const calls: Headers[] = []
    vi.stubGlobal("fetch", async (url: string, init: RequestInit) => {
      expect(url).toBe(apiUrl + "/api/v1/auth/session")
      expect(init.cache).toBe("no-store")
      expect(init.redirect).toBe("error")
      const headers = new Headers(init.headers)
      calls.push(headers)
      return Response.json({ ...session, sessionId: headers.get("cookie") })
    })
    const result = await Promise.all(
      ["first", "second"].map((value) =>
        getSession({
          apiUrl,
          cookieHeader:
            "tracking=discard; swastholink-session=" +
            value +
            "; XSRF-TOKEN=discard",
          requireGateway: "true",
          gatewaySecret: "origin-key",
          requestId: "40871151-72b9-46ad-b481-faa695b26d49",
        })
      )
    )
    expect(result.map((x) => x?.sessionId)).toEqual([
      "swastholink-session=first",
      "swastholink-session=second",
    ])
    expect(result[0]?.activeWorkspaceId).toBeNull()
    expect(result[0]?.capabilities).toEqual(["account.read"])
    expect(result[0]?.memberships.map((m) => m.capabilities)).toEqual([
      ["provider.enter"],
      [],
    ])
    expect(calls[0]?.get("X-Gateway-Secret")).toBe("origin-key")
    expect(calls[0]?.get("X-Request-ID")).toBe(
      "40871151-72b9-46ad-b481-faa695b26d49"
    )
  })

  it("distinguishes an outage from a confirmed guest", async () => {
    const options = { apiUrl, cookieHeader: "swastholink-session=fixture" }
    const fetcher = vi
      .fn()
      .mockResolvedValueOnce(new Response(null, { status: 401 }))
      .mockResolvedValueOnce(new Response(null, { status: 503 }))
      .mockRejectedValueOnce(new TypeError("fetch failed"))
    vi.stubGlobal("fetch", fetcher)
    expect(await getSession(options)).toBeNull()
    await expect(getSession(options)).rejects.toMatchObject({
      code: "SESSION_UNAVAILABLE",
    })
    await expect(getSession(options)).rejects.toMatchObject({
      code: "SESSION_UNAVAILABLE",
    })
  })

  it("rejects ambiguous credentials and inactive, expired or malformed sessions", async () => {
    const fetcher = vi.fn()
    vi.stubGlobal("fetch", fetcher)
    const options = {
      apiUrl,
      sessionCookieName: "custom",
      cookieHeader: "custom=synthetic",
    }
    expect(
      await getSession({ ...options, cookieHeader: "custom=a; custom=b" })
    ).toBeNull()
    expect(fetcher).not.toHaveBeenCalled()
    for (const invalid of [
      { expiresAt: "2020-01-01T00:00:00Z" },
      { identity: { ...session.identity, status: "suspended" } },
      { capabilities: [{ code: "admin.enter", scope: "workspace" }] },
      {
        capabilities: [
          { code: "admin.enter", scope: "platform", workspaceId: "a" },
        ],
      },
      { memberships: null },
    ]) {
      fetcher.mockResolvedValueOnce(Response.json({ ...session, ...invalid }))
      expect(await getSession(options)).toBeNull()
    }
    expect(fetcher).toHaveBeenCalledTimes(5)
  })
})
