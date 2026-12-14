// @vitest-environment node
import { afterEach, describe, expect, it, vi } from "vitest"

afterEach(() => {
  vi.unstubAllEnvs()
})

describe("account mount", () => {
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
