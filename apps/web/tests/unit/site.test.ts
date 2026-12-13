import { describe, expect, it } from "vitest"
import { siteConfig } from "../../src/config/site"

describe("web site configuration", () => {
  it("defines public site metadata", () => {
    expect(siteConfig.name).toBe("SwasthoLink")
  })
})
