import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { MedicalHistoryList } from "@/features/medical-history"

const api = vi.hoisted(() => ({ list: vi.fn(), participations: vi.fn() }))
vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    clinical: { records: { list: api.list } },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function record(
  id: string,
  eventAt: string,
  recordKind = "diagnosis",
  status = "final"
) {
  return {
    id,
    patientId: "patient",
    recordKind,
    status,
    sourceKind: "clinician",
    source: null,
    eventAt,
    recordedAt: eventAt,
    workspace: { id: "workspace-1", name: "City Clinic" },
    author: { name: "Dr Asha" },
    version: 1,
    hasContent: true,
  }
}

function page(data: unknown[], total = data.length) {
  return { data, meta: { page: 1, perPage: 20, total } }
}

it("groups the patient's own records by year", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(
    page([
      record("record-1", "2025-06-01T09:00:00Z"),
      record("record-2", "2026-02-11T09:00:00Z"),
      record("record-3", "2026-08-19T09:00:00Z", "observation"),
    ])
  )

  render(await MedicalHistoryList({ page: 1 }))

  expect(api.list).toHaveBeenCalledWith({
    patientId: "patient",
    recordKind: undefined,
    page: 1,
    perPage: 20,
  })
  expect(screen.getByText("2026")).toBeTruthy()
  expect(screen.getByText("2025")).toBeTruthy()
  expect(screen.getAllByText("Diagnosis").length).toBe(2)
  expect(screen.getByText("Observation")).toBeTruthy()
})

it("does not read any history without an active patient profile", async () => {
  api.participations.mockResolvedValue([])

  render(await MedicalHistoryList({ page: 1 }))

  expect(api.list).not.toHaveBeenCalled()
  expect(screen.getByRole("alert")).toBeTruthy()
})

it("says the history is empty rather than that the patient has no entries", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([]))

  render(await MedicalHistoryList({ page: 1 }))

  expect(screen.getByText("No medical history yet")).toBeTruthy()
})

it("marks a record that was entered in error", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(
    page([
      record(
        "record-1",
        "2026-02-11T09:00:00Z",
        "diagnosis",
        "entered_in_error"
      ),
    ])
  )

  render(await MedicalHistoryList({ page: 1 }))

  expect(screen.getByText("Entered in error")).toBeTruthy()
})
