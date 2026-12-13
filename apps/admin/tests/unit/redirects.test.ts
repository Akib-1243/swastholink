import { expect, it } from "vitest"
import { safeLocalRedirect } from "../../src/lib/auth/redirects"
it("rejects external redirects", () => {
  expect(safeLocalRedirect("//evil.invalid")).toBe("/")
  expect(safeLocalRedirect("https://evil.invalid")).toBe("/")
  expect(safeLocalRedirect("/dashboard")).toBe("/dashboard")
})
