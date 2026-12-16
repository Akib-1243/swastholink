import { describe, expect, it } from "vitest"
import { parseLabReportDetail } from "@/features/diagnostics/schemas/lab-report-detail"
import { parseLabReportList } from "@/features/diagnostics/schemas/lab-report-list"

const id = "00000000-0000-4000-8000-000000000001"

describe("lab report schemas", () => {
  it("accepts the API's paged envelope with perPage", () => {
    const result = parseLabReportList(
      {
        data: [
          {
            id,
            title: "Blood count",
            conclusion: null,
            reportStatus: "final",
            issuedAt: "2026-01-02T12:00:00Z",
            observationIds: [],
            record: {
              id: "00000000-0000-4000-8000-000000000002",
              status: "amended",
            },
          },
        ],
        meta: { page: 1, perPage: 20, total: 21 },
      },
      1,
      20
    )

    expect(result.hasNext).toBe(true)
    expect(result.data).toEqual([
      {
        id,
        title: "Blood count",
        reportStatus: "final",
        issuedAt: "2026-01-02T12:00:00Z",
        record: { status: "amended" },
      },
    ])
  })

  it("refuses a page that is not the one that was asked for", () => {
    expect(() =>
      parseLabReportList(
        { data: [], meta: { page: 2, perPage: 20, total: 0 } },
        1,
        20
      )
    ).toThrow()
    expect(() =>
      parseLabReportList(
        { data: [], meta: { page: 1, per_page: 20, total: 0 } },
        1,
        20
      )
    ).toThrow()
  })

  it("accepts a report detail with its measured values", () => {
    const report = parseLabReportDetail({
      id,
      title: "Blood count",
      conclusion: "Normal.",
      reportStatus: "preliminary",
      issuedAt: "2026-01-02T12:00:00Z",
      observationIds: ["00000000-0000-4000-8000-000000000011"],
      record: {
        patientId: "00000000-0000-4000-8000-000000000031",
        status: "final",
      },
      results: [
        {
          record: {
            id: "00000000-0000-4000-8000-000000000021",
            recordKind: "observation",
            status: "final",
          },
          content: {
            id: "00000000-0000-4000-8000-000000000011",
            display: "Haemoglobin",
            valueKind: "numeric",
            value: "13.5",
            unit: "g/dL",
            referenceRange: "12-16 g/dL",
            interpretation: "N",
          },
        },
      ],
    })

    expect(report.reportStatus).toBe("preliminary")
    expect(report.results[0]?.content?.display).toBe("Haemoglobin")
  })

  it("refuses an unknown report status", () => {
    expect(() =>
      parseLabReportDetail({
        id,
        title: "Blood count",
        conclusion: null,
        reportStatus: "released",
        issuedAt: null,
        observationIds: [],
        record: {
          patientId: "00000000-0000-4000-8000-000000000031",
          status: "final",
        },
        results: [],
      })
    ).toThrow()
  })
})
