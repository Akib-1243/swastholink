// @vitest-environment node
import { NextRequest } from "next/server"
import { afterEach, describe, expect, it, vi } from "vitest"
import { proxy } from "@/proxy"

vi.mock("server-only", () => ({}))

afterEach(() => {
  vi.unstubAllEnvs()
})

describe("protected frontend origins", () => {
  const url = "https://origin.example.test/account/login"

  it("rejects direct requests and fails closed when the credential is missing", () => {
    vi.stubEnv("REQUIRE_GATEWAY", "true")
    vi.stubEnv("GATEWAY_SHARED_SECRET", "")
    expect(proxy(new NextRequest(url)).status).toBe(403)
    vi.stubEnv("GATEWAY_SHARED_SECRET", "synthetic")
    expect(proxy(new NextRequest(url)).status).toBe(403)
  })

  it("strips the origin credential before rendering", () => {
    vi.stubEnv("REQUIRE_GATEWAY", "true")
    vi.stubEnv("GATEWAY_SHARED_SECRET", "synthetic")
    const res = proxy(
      new NextRequest(url, {
        headers: {
          "X-Gateway-Secret": "synthetic",
          "X-Request-ID": "request-1",
        },
      })
    )
    expect(res.headers.get("x-middleware-next")).toBe("1")
    expect(res.headers.get("x-middleware-request-x-request-id")).toBe(
      "request-1"
    )
    expect(res.headers.has("x-middleware-request-x-gateway-secret")).toBe(false)
    expect(res.headers.has("x-gateway-secret")).toBe(false)
  })

  it("keeps browser links and manifests inside the account mount", async () => {
    vi.stubEnv("NEXT_PUBLIC_APP_URL", "http://localhost:3000")
    const { accountPath, routes } = await import("@/lib/routes")
    const { default: manifest } = await import("@/app/manifest")
    expect(accountPath(routes.account.overview)).toBe("/account/overview")
    expect(manifest().start_url).toBe("/account/")
    expect(manifest().icons?.[0]?.src).toBe(
      "/account/icons/swastholink-192.png"
    )
  })
})
