import { describe, expect, it } from "vitest"
import { routePatterns } from "../src/lib/routes"

describe("route inventory", () => {
  it("contains the complete current Admin route inventory", () => {
    expect(routePatterns).toHaveLength(103)
    expect(new Set(routePatterns).size).toBe(routePatterns.length)
    for (const route of routePatterns) {
      expect(route.startsWith("/")).toBe(true)
      expect(route).not.toContain("[locale]")
      expect(route).not.toMatch(/[()]/)
    }
  })
})
