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
    expect(clampPageSize(500)).toBe(50)
    expect(clampPageSize(undefined)).toBe(20)
  })

  it("validates health and discovery payloads", () => {
    expect(parseHealthResponse({ status: "ok" })).toEqual({ status: "ok" })
    expect(() => parseHealthResponse({ status: "broken" })).toThrow()
    expect(
      parseDiscoveryResponse({
        data: [
          {
            id: "svc_1",
            category: "services",
            type: null,
            slug: "general-consultation",
            title: "General Consultation",
            description: "Outpatient consultation",
          },
        ],
        meta: { page: 1, perPage: 20, total: 1 },
      }).data
    ).toHaveLength(1)
    expect(() =>
      parseDiscoveryResponse({
        data: [{ id: "x", category: "patients" }],
        meta: { page: 1, perPage: 20, total: 1 },
      })
    ).toThrow()
  })
})
