import { describe, expect, it } from "vitest"
import {
  assertIdentifier,
  clampPageSize,
  parseDiscoveryResponse,
  parseHealthResponse,
} from "../src"

describe("@swastholink/contracts", () => {
  it("validates identifiers and clamps pagination limits", () => {
    expect(assertIdentifier("org_123")).toBe("org_123")
    expect(() => assertIdentifier("../bad")).toThrow()
    expect(clampPageSize(500)).toBe(100)
    expect(clampPageSize(undefined)).toBe(20)
  })

  it("validates health and discovery payloads", () => {
    expect(parseHealthResponse({ status: "ok" })).toEqual({ status: "ok" })
    expect(() => parseHealthResponse({ status: "broken" })).toThrow()
    expect(
      parseDiscoveryResponse({
        mode: "synthetic",
        items: [
          {
            id: "svc_1",
            category: "services",
            title: "General Consultation",
            description: "Outpatient consultation",
          },
        ],
      }).items
    ).toHaveLength(1)
  })
})
