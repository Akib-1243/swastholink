import { describe, expect, it } from "vitest"
import { existsSync } from "node:fs"
describe("provider structure", () => {
  it("has workspace entry", () => {
    expect(existsSync("src/app/(provider)/workspaces/page.tsx")).toBe(true)
  })
})
