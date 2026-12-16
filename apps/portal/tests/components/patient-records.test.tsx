import { ApiError } from "@swastholink/api-client"
import type {
  PatientRecord,
  PatientRecordDetails,
} from "@swastholink/contracts"
import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, beforeEach, describe, expect, it, vi } from "vitest"
import {
  HealthRecordDetails,
  HealthRecordFilters,
  PatientRecordList,
} from "@/features/health-records"

const api = vi.hoisted(() => ({
  participations: vi.fn(),
  listRecords: vi.fn(),
  getRecordById: vi.fn(),
}))

vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    clinical: {
      records: {
        list: api.listRecords,
        getById: api.getRecordById,
      },
    },
  }),
}))

const finalRecord: PatientRecord = {
  id: "rec-final",
  patientId: "patient",
  recordKind: "observation",
  status: "final",
  sourceKind: "clinician",
  source: null,
  eventAt: "2026-01-03T09:00:00Z",
  recordedAt: "2026-01-03T09:05:00Z",
  workspace: { id: "ws-1", name: "Dhaka Clinic" },
  author: { name: "Dr. Max Member" },
  version: 1,
  hasContent: true,
}

const amendedRecord: PatientRecord = {
  ...finalRecord,
  id: "rec-amended",
  recordKind: "diagnosis",
  status: "amended",
  version: 2,
}

const errorRecord: PatientRecord = {
  ...finalRecord,
  id: "rec-error",
  recordKind: "allergy",
  status: "entered_in_error",
  version: 3,
}

const detailedAmendedRecord: PatientRecordDetails = {
  ...amendedRecord,
  sourceKind: "external_system",
  author: null,
  source: {
    system: "National Lab Exchange",
    resourceType: "Condition",
    externalId: "ext-42",
    importedAt: "2026-01-03T10:00:00Z",
  },
  amendments: [
    {
      reasonCode: "incorrect_entry",
      previousEventAt: "2026-01-02T09:00:00Z",
      previousStatus: "final",
      previousContent: {
        display: "Seasonal allergy",
        clinicalStatus: "active",
      },
      amendedAt: "2026-01-04T06:00:00Z",
      amendedBy: "Dr. Max Member",
    },
  ],
}

beforeEach(() => {
  api.participations
    .mockReset()
    .mockResolvedValue([{ id: "patient", kind: "patient", status: "active" }])
  api.listRecords.mockReset()
  api.getRecordById.mockReset()
})

afterEach(cleanup)

describe("HealthRecordFilters", () => {
  it("renders filter links for all records and every record kind", () => {
    render(<HealthRecordFilters activeKind="diagnosis" />)

    const allLink = screen.getByRole("link", { name: "All records" })
    expect(allLink.getAttribute("href")).toBe("/health/records")
    expect(allLink.getAttribute("aria-current")).toBeNull()

    const diagnosisLink = screen.getByRole("link", { name: "Diagnosis" })
    expect(diagnosisLink.getAttribute("href")).toBe(
      "/health/records?recordKind=diagnosis"
    )
    expect(diagnosisLink.getAttribute("aria-current")).toBe("page")
  })
})

describe("PatientRecordList", () => {
  it("requests the patient's own records and marks corrected and entered-in-error entries", async () => {
    api.listRecords.mockResolvedValue({
      data: [finalRecord, amendedRecord, errorRecord],
      meta: { page: 1, perPage: 20, total: 3 },
    })

    render(await PatientRecordList({ page: 1 }))

    expect(api.listRecords).toHaveBeenCalledWith({
      patientId: "patient",
      recordKind: undefined,
      page: 1,
      perPage: 20,
    })

    expect(screen.getByText("Showing 1–3 of 3 records")).toBeTruthy()
    expect(screen.getByText("Observation")).toBeTruthy()
    expect(screen.getByText("Corrected")).toBeTruthy()
    expect(screen.getByText("Entered in error")).toBeTruthy()
    expect(
      screen.getByText("Entered in error — kept for history only.")
    ).toBeTruthy()
    expect(
      screen.getByText("This record has been corrected (version 2).")
    ).toBeTruthy()

    const links = screen.getAllByRole("link", { name: "View record" })
    expect(links[0]?.getAttribute("href")).toBe("/health/records/rec-final")
    expect(links[1]?.getAttribute("href")).toBe("/health/records/rec-amended")
    expect(links[2]?.getAttribute("href")).toBe("/health/records/rec-error")
  })

  it("renders pagination preserving the active recordKind filter", async () => {
    api.listRecords.mockResolvedValue({
      data: [amendedRecord],
      meta: { page: 2, perPage: 20, total: 45 },
    })

    render(await PatientRecordList({ recordKind: "diagnosis", page: 2 }))

    expect(api.listRecords).toHaveBeenCalledWith({
      patientId: "patient",
      recordKind: "diagnosis",
      page: 2,
      perPage: 20,
    })
    expect(screen.getByText("Page 2 of 3")).toBeTruthy()
    expect(
      screen
        .getByRole("link", { name: "Go to previous page" })
        .getAttribute("href")
    ).toBe("/health/records?recordKind=diagnosis")
    expect(
      screen.getByRole("link", { name: "Go to next page" }).getAttribute("href")
    ).toBe("/health/records?recordKind=diagnosis&page=3")
  })

  it("shows empty states for unfiltered and filtered results", async () => {
    api.listRecords.mockResolvedValue({
      data: [],
      meta: { page: 1, perPage: 20, total: 0 },
    })

    render(await PatientRecordList({ page: 1 }))
    expect(screen.getByText("No health records yet")).toBeTruthy()

    cleanup()
    render(await PatientRecordList({ recordKind: "allergy", page: 1 }))
    expect(screen.getByText("No matching health records")).toBeTruthy()
    expect(
      screen
        .getByRole("link", { name: "Show all records" })
        .getAttribute("href")
    ).toBe("/health/records")
  })

  it("shows an error alert when the request fails or the account has no patient profile", async () => {
    api.listRecords.mockRejectedValue(new Error("offline"))

    render(await PatientRecordList({ recordKind: "diagnosis", page: 2 }))
    expect(screen.getByRole("alert").textContent).toContain(
      "Your health records could not be loaded"
    )
    expect(
      screen.getByRole("link", { name: "Try again" }).getAttribute("href")
    ).toBe("/health/records?recordKind=diagnosis&page=2")

    cleanup()
    api.listRecords.mockReset()
    api.participations.mockResolvedValue([])

    render(await PatientRecordList({ page: 1 }))
    expect(screen.getByRole("alert")).toBeTruthy()
    expect(api.listRecords).not.toHaveBeenCalled()
  })
})

describe("HealthRecordDetails", () => {
  it("shows date, source, status and correction history for an amended record", async () => {
    api.getRecordById.mockResolvedValue(detailedAmendedRecord)

    render(await HealthRecordDetails({ recordId: "rec-amended" }))

    expect(api.getRecordById).toHaveBeenCalledWith("rec-amended")
    expect(screen.getByText("Corrected record")).toBeTruthy()
    expect(screen.getAllByText("External system")).toHaveLength(2)
    expect(screen.getByText("National Lab Exchange")).toBeTruthy()
    expect(screen.getByText("Incorrect entry")).toBeTruthy()
    expect(screen.getByText("Previously Final")).toBeTruthy()
    expect(screen.getByText("Seasonal allergy")).toBeTruthy()
  })

  it("marks records entered in error prominently", async () => {
    api.getRecordById.mockResolvedValue({
      ...errorRecord,
      amendments: [],
    })

    render(await HealthRecordDetails({ recordId: "rec-error" }))

    expect(
      screen.getByText(
        "This record was marked as entered in error. It is kept for history and should not be relied on."
      )
    ).toBeTruthy()
    expect(
      screen.getByText("No corrections have been recorded for this entry.")
    ).toBeTruthy()
  })

  it("shows not found when the API returns 404 or the record belongs to another patient", async () => {
    api.getRecordById.mockRejectedValue(new ApiError(404))

    render(await HealthRecordDetails({ recordId: "rec-missing" }))
    expect(screen.getByText("Record not found")).toBeTruthy()
    expect(
      screen.getByRole("link", { name: "Back to records" }).getAttribute("href")
    ).toBe("/health/records")

    cleanup()
    api.getRecordById.mockResolvedValue({
      ...detailedAmendedRecord,
      patientId: "another-patient",
    })

    render(await HealthRecordDetails({ recordId: "rec-other" }))
    expect(screen.getByText("Record not found")).toBeTruthy()

    cleanup()
    api.getRecordById.mockReset()
    render(await HealthRecordDetails({ recordId: "../bad-id" }))
    expect(screen.getByText("Record not found")).toBeTruthy()
    expect(api.getRecordById).not.toHaveBeenCalled()
  })

  it("shows an error alert with retry when loading fails unexpectedly", async () => {
    api.getRecordById.mockRejectedValue(new ApiError(500))

    render(await HealthRecordDetails({ recordId: "rec-final" }))
    expect(screen.getByRole("alert").textContent).toContain(
      "This record could not be loaded"
    )
    expect(
      screen.getByRole("link", { name: "Try again" }).getAttribute("href")
    ).toBe("/health/records/rec-final")
  })
})
