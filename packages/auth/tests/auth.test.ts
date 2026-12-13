import { describe, expect, it } from "vitest"
import {
  UnauthenticatedError,
  buildLoginRedirectUrl,
  isSessionExpired,
  requireAuthSession,
  sanitizeReturnUrl,
} from "../src"

describe("@swastholink/auth", () => {
  it("sanitizes return URLs and rejects open redirects", () => {
    expect(sanitizeReturnUrl("/dashboard?tab=1")).toBe("/dashboard?tab=1")
    expect(sanitizeReturnUrl("//evil.invalid")).toBe("/")
    expect(sanitizeReturnUrl("https://evil.invalid")).toBe("/")
    expect(
      buildLoginRedirectUrl({
        accountOrigin: "https://account.swastholink.test",
        returnTo: "/appointments",
      })
    ).toBe("https://account.swastholink.test/login?returnTo=%2Fappointments")
  })

  it("fails closed on null or expired sessions", () => {
    expect(() => requireAuthSession(null)).toThrow(UnauthenticatedError)
    expect(isSessionExpired({ expiresAt: "2020-01-01T00:00:00Z" })).toBe(true)
  })
})
