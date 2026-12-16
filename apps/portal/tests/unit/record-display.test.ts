import type { PatientRecord } from "@swastholink/contracts"
import { describe, expect, it } from "vitest"
import {
  buildHealthRecordsHref,
  formatPreviousContent,
  formatRecordTimestamp,
  formatSourceSummary,
  parsePage,
  parseRecordKind,
} from "@/features/health-records/utils/record-display"

const baseRecord: PatientRecord = {
  id: "rec-1",
  patientId: "patient-1",
  recordKind: "observation",
  status: "final",
  sourceKind: "clinician",
  source: null,
  eventAt: "2026-01-02T09:00:00Z",
  recordedAt: "2026-01-02T09:05:00Z",
  workspace: { id: "ws-1", name: "Dhaka Clinic" },
  author: { name: "Dr. Max Member" },
  version: 1,
  hasContent: true,
}

describe("parseRecordKind", () => {
  it("accepts valid record kinds and ignores unknown values", () => {
    expect(parseRecordKind("diagnosis")).toBe("diagnosis")
    expect(parseRecordKind(["allergy", "diagnosis"])).toBe("allergy")
    expect(parseRecordKind("secrets")).toBeUndefined()
    expect(parseRecordKind(undefined)).toBeUndefined()
  })
})

describe("parsePage", () => {
  it("parses positive integers and defaults invalid values to 1", () => {
    expect(parsePage("3")).toBe(3)
    expect(parsePage(["2", "5"])).toBe(2)
    expect(parsePage("0")).toBe(1)
    expect(parsePage("-1")).toBe(1)
    expect(parsePage("abc")).toBe(1)
    expect(parsePage("1.5")).toBe(1)
    expect(parsePage(undefined)).toBe(1)
  })
})

describe("buildHealthRecordsHref", () => {
  it("builds URLs preserving recordKind and omitting page=1", () => {
    expect(buildHealthRecordsHref({})).toBe("/health/records")
    expect(buildHealthRecordsHref({ page: 1 })).toBe("/health/records")
    expect(buildHealthRecordsHref({ recordKind: "diagnosis", page: 1 })).toBe(
      "/health/records?recordKind=diagnosis"
    )
    expect(buildHealthRecordsHref({ recordKind: "diagnosis", page: 2 })).toBe(
      "/health/records?recordKind=diagnosis&page=2"
    )
    expect(buildHealthRecordsHref({ page: 3 })).toBe("/health/records?page=3")
  })
})

describe("formatRecordTimestamp", () => {
  it("formats UTC ISO timestamps in Asia/Dhaka and handles invalid strings", () => {
    expect(formatRecordTimestamp("2026-01-02T09:00:00Z")).toBe(
      "2 Jan 2026, 15:00 (Dhaka)"
    )
    expect(formatRecordTimestamp("not-a-date")).toBe("Not available")
  })
})

describe("formatSourceSummary", () => {
  it("formats clinician and external system sources", () => {
    expect(formatSourceSummary(baseRecord)).toBe(
      "Dr. Max Member · Dhaka Clinic"
    )
    expect(
      formatSourceSummary({
        ...baseRecord,
        sourceKind: "external_system",
        author: null,
        source: {
          system: "Partner Lab",
          resourceType: "Observation",
          externalId: "ext-1",
          importedAt: "2026-01-02T10:00:00Z",
        },
      })
    ).toBe("Imported from Partner Lab")
  })
})

describe("formatPreviousContent", () => {
  it("formats key-value pairs cleanly and returns empty for null", () => {
    expect(formatPreviousContent(null)).toEqual([])
    expect(
      formatPreviousContent({
        clinicalStatus: "active",
        reaction: null,
        verified: true,
      })
    ).toEqual([
      { label: "Clinical status", value: "active" },
      { label: "Reaction", value: "Not provided" },
      { label: "Verified", value: "Yes" },
    ])
  })
})
