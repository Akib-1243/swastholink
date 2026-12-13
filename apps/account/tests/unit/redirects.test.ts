import { expect, it } from "vitest"
import { safeLocalRedirect } from "../../src/lib/auth/redirects"
it("rejects external destinations", () => {
  for (const value of ["//evil.test", "https://evil.test", "/\\evil.test"])
    expect(safeLocalRedirect(value, "/")).toBe("/")
})
it("preserves local destinations", () =>
  expect(safeLocalRedirect("/profile?x=1", "/")).toBe("/profile?x=1"))
