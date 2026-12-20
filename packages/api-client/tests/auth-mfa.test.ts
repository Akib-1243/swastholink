import { describe, expect, it } from "vitest"
import { createBrowserClient } from "../src/browser"

const SESSION = {
  sessionId: "session-1",
  identity: {
    id: "user-1",
    name: "Test Patient",
    email: "mfa@example.test",
    emailVerified: true,
    status: "active",
  },
  participations: [],
  memberships: [],
  capabilities: [],
  expiresAt: "2099-01-01T00:00:00Z",
}

describe("sign-in with two-step verification", () => {
  it("returns the challenge from a 202 login and completes it with the code", async () => {
    const calls: string[] = []
    let tokens = 0
    const client = createBrowserClient("https://example.test", true, {
      fetcher: async (url) => {
        const path = new URL(String(url)).pathname
        calls.push(path)
        if (path === "/api/v1/auth/csrf") {
          tokens += 1
          return Response.json({ token: `csrf-${tokens}` })
        }
        if (path === "/api/v1/auth/login") {
          return Response.json(
            {
              status: "mfa_required",
              methods: ["totp"],
              expiresAt: "2026-12-20T10:10:00Z",
            },
            { status: 202 }
          )
        }
        if (path === "/api/v1/auth/mfa/verify") {
          return Response.json(SESSION)
        }
        throw new Error(`unexpected ${path}`)
      },
    })

    const challenge = await client.platform.auth.login({
      email: "mfa@example.test",
      password: "MfaPass12345!",
    })
    expect(challenge).toEqual({
      status: "mfa_required",
      methods: ["totp"],
      expiresAt: "2026-12-20T10:10:00Z",
    })

    const session = await client.platform.auth.verifyMfa("123456")
    expect(session.identity.email).toBe("mfa@example.test")
    expect(calls).toEqual([
      "/api/v1/auth/csrf",
      "/api/v1/auth/login",
      "/api/v1/auth/mfa/verify",
    ])
  })

  it("refuses a malformed challenge", async () => {
    const client = createBrowserClient("https://example.test", true, {
      fetcher: async (url) => {
        const path = new URL(String(url)).pathname
        if (path === "/api/v1/auth/csrf") {
          return Response.json({ token: "csrf-1" })
        }
        return Response.json(
          { status: "mfa_required", methods: "totp" },
          { status: 202 }
        )
      },
    })

    await expect(
      client.platform.auth.login({
        email: "mfa@example.test",
        password: "MfaPass12345!",
      })
    ).rejects.toMatchObject({ code: "INVALID_RESPONSE" })
  })
})
