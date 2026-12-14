import { describe, expect, it } from "vitest"
import {
  UnauthenticatedError,
  buildLoginRedirectUrl,
  isSessionExpired,
  requireAuthSession,
  resolvePublicUrls,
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

  it("retains mounted login and allowlisted cross-app destinations", () => {
    const accountOrigin = "https://platform.test/account"
    const returnTo = "https://platform.test/portal/dashboard"
    const login = new URL(buildLoginRedirectUrl({ accountOrigin, returnTo }))
    expect(login.pathname).toBe("/account/login")
    expect(login.searchParams.get("returnTo")).toBe(returnTo)
    expect(
      buildLoginRedirectUrl({
        accountOrigin,
        returnTo: "https://untrusted.test/",
      })
    ).toBe("https://platform.test/account/login")
    expect(sanitizeReturnUrl("/x/..//untrusted.test")).toBe("/")
    expect(sanitizeReturnUrl("/x/%2e%2e//untrusted.test")).toBe("/")
    expect(() =>
      buildLoginRedirectUrl({ accountOrigin: "https://platform.test/other" })
    ).toThrow()
  })

  it("fails closed on null or expired sessions", () => {
    expect(() => requireAuthSession(null)).toThrow(UnauthenticatedError)
    expect(isSessionExpired({ expiresAt: "2020-01-01T00:00:00Z" })).toBe(true)
  })

  it("validates mount paths and keeps browser traffic on the canonical origin", () => {
    const web = "https://platform.test"
    const values = { web, basePath: "/portal" }
    expect(resolvePublicUrls("portal", values)).toMatchObject({
      webUrl: web,
      accountUrl: web + "/account",
      appUrl: web + "/portal",
      apiUrl: web,
    })
    expect(
      resolvePublicUrls("web", { web, account: web + "/account" }).apiUrl
    ).toBe(web)
    expect(resolvePublicUrls("portal", {}).appUrl).toBe("http://localhost:3002")
    expect(() =>
      resolvePublicUrls("portal", { ...values, api: "https://upstream.test" })
    ).toThrow()
    expect(() =>
      resolvePublicUrls("portal", {
        ...values,
        web: "http://localhost.example.test",
      })
    ).toThrow()
    expect(() => resolvePublicUrls("admin", values)).toThrow()
  })
})
