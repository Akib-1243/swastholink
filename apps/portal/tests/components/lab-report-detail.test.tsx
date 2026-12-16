import { ApiError } from "@swastholink/api-client"
import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { LabReportDetail } from "@/features/diagnostics"

const api = vi.hoisted(() => ({
  participations: vi.fn(),
  list: vi.fn(),
  getById: vi.fn(),
}))

vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    diagnostics: { results: { list: api.list, getById: api.getById } },
  }),
}))

const observationId = "00000000-0000-4000-8000-000000000011"

const report = (changes: Record<string, unknown> = {}) => ({
  id: "00000000-0000-4000-8000-000000000001",
  title: "Blood count",
  conclusion: "Haemoglobin is within the reference range.",
  reportStatus: "preliminary",
  issuedAt: "2026-01-02T20:30:00Z",
  record: { patientId: "patient", status: "final" },
  observationIds: [observationId],
  results: [
    {
      record: {
        id: "00000000-0000-4000-8000-000000000021",
        recordKind: "observation",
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
  ...changes,
})

beforeEach(() => {
  api.participations
    .mockReset()
    .mockResolvedValue([{ id: "patient", kind: "patient", status: "active" }])
  api.list.mockReset()
  api.getById.mockReset()
})

afterEach(cleanup)

it("shows a preliminary report with its values and clearly marks it", async () => {
  api.getById.mockResolvedValue(report())

  render(
    await LabReportDetail({
      reportId: "00000000-0000-4000-8000-000000000001",
    })
  )

  expect(api.getById).toHaveBeenCalledWith(
    "00000000-0000-4000-8000-000000000001",
    expect.any(Object)
  )
  expect(screen.getByText("Preliminary report")).toBeTruthy()
  expect(
    screen.getByText("These results are not final and may change.")
  ).toBeTruthy()
  expect(screen.getAllByText("Preliminary")).toHaveLength(2)
  expect(screen.getByText("Blood count")).toBeTruthy()
  expect(screen.getByText("3 Jan 2026")).toBeTruthy()
  expect(
    screen.getByText("Haemoglobin is within the reference range.")
  ).toBeTruthy()
  expect(screen.getByText("Haemoglobin")).toBeTruthy()
  expect(screen.getByText("13.5 g/dL")).toBeTruthy()
  expect(screen.getByText("Reference range: 12-16 g/dL")).toBeTruthy()
  expect(screen.getByText("Lab flag: N")).toBeTruthy()
  expect(screen.queryByText("Some measured values are not shown")).toBeNull()
})

it("says when fewer values are returned than the report lists", async () => {
  api.getById.mockResolvedValue(
    report({
      conclusion: null,
      reportStatus: "final",
      observationIds: [observationId, "00000000-0000-4000-8000-000000000012"],
    })
  )

  render(
    await LabReportDetail({
      reportId: "00000000-0000-4000-8000-000000000001",
    })
  )

  expect(screen.queryByText("Preliminary report")).toBeNull()
  expect(screen.getAllByText("Final")).toHaveLength(2)
  expect(screen.getByText("Not available")).toBeTruthy()
  expect(screen.getByText("Some measured values are not shown")).toBeTruthy()
  expect(
    screen.getByText(
      "This report lists 2 measured values, but only 1 is available to view."
    )
  ).toBeTruthy()
})

it("names missing values when none can be shown", async () => {
  api.getById.mockResolvedValue(
    report({
      reportStatus: "final",
      observationIds: [observationId],
      results: [],
    })
  )

  render(
    await LabReportDetail({
      reportId: "00000000-0000-4000-8000-000000000001",
    })
  )

  expect(screen.getByText("Some measured values are not shown")).toBeTruthy()
  expect(
    screen.getByText("No measured values are available to view.")
  ).toBeTruthy()
})

it("warns about a report entered in error and does not call it final", async () => {
  api.getById.mockResolvedValue(
    report({
      reportStatus: "final",
      record: { patientId: "patient", status: "entered_in_error" },
    })
  )

  render(
    await LabReportDetail({ reportId: "00000000-0000-4000-8000-000000000001" })
  )

  expect(screen.getByRole("alert").textContent).toContain(
    "should not be relied on"
  )
  expect(screen.queryByText("Final")).toBeNull()
})

it("says when a report has been corrected", async () => {
  api.getById.mockResolvedValue(
    report({
      reportStatus: "final",
      record: { patientId: "patient", status: "amended" },
    })
  )

  render(
    await LabReportDetail({ reportId: "00000000-0000-4000-8000-000000000001" })
  )

  expect(screen.getByText("Corrected report")).toBeTruthy()
  expect(screen.getAllByText("Final")).toHaveLength(2)
})

it("shows not found for a missing, invalid or another patient's report", async () => {
  const reportId = "00000000-0000-4000-8000-000000000001"
  api.getById.mockRejectedValue(new ApiError(404))
  render(await LabReportDetail({ reportId }))
  expect(screen.getByText("Lab report not found")).toBeTruthy()

  cleanup()
  // For example, one that a family member shares with this account.
  api.getById.mockResolvedValue(
    report({ record: { patientId: "someone-else", status: "final" } })
  )
  render(await LabReportDetail({ reportId }))
  expect(screen.getByText("Lab report not found")).toBeTruthy()
  expect(screen.queryByText("Blood count")).toBeNull()

  cleanup()
  api.getById.mockReset()
  render(await LabReportDetail({ reportId: "../bad-id" }))
  expect(screen.getByText("Lab report not found")).toBeTruthy()
  expect(api.getById).not.toHaveBeenCalled()
})

it("offers another try and a way back when a report cannot be loaded", async () => {
  api.getById.mockRejectedValue(new ApiError(500))

  render(
    await LabReportDetail({
      reportId: "00000000-0000-4000-8000-000000000001",
    })
  )

  expect(screen.getByRole("alert").textContent).toContain(
    "Lab report could not be loaded"
  )
  expect(
    screen.getByRole("link", { name: "Try again" }).getAttribute("href")
  ).toBe("/health/lab-reports/00000000-0000-4000-8000-000000000001")
  expect(
    screen
      .getByRole("link", { name: "Back to lab reports" })
      .getAttribute("href")
  ).toBe("/health/lab-reports")
  expect(screen.queryByText("Blood count")).toBeNull()
})

it("does not ask for a report when the account has no patient profile", async () => {
  api.participations.mockResolvedValue([])

  render(
    await LabReportDetail({
      reportId: "00000000-0000-4000-8000-000000000001",
    })
  )

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(api.getById).not.toHaveBeenCalled()
})
