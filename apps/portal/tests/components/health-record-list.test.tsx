import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { HealthRecordList } from "@/features/health-records"

const api = vi.hoisted(() => ({
  participations: vi.fn(),
  diagnoses: vi.fn(),
  allergies: vi.fn(),
}))

vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    clinical: {
      diagnoses: { list: api.diagnoses },
      allergies: { list: api.allergies },
    },
  }),
}))

const record = (status: "active" | "resolved" = "active") => ({
  id: "00000000-0000-4000-8000-000000000001",
  display: "Asthma",
  clinicalStatus: status,
  record: {
    status: "final",
    sourceKind: "clinician",
    source: null,
    eventAt: "2026-01-02T09:00:00Z",
  },
})

beforeEach(() => {
  api.participations
    .mockReset()
    .mockResolvedValue([{ id: "patient", kind: "patient", status: "active" }])
  api.diagnoses.mockReset()
  api.allergies.mockReset()
})
afterEach(cleanup)

it("shows active and resolved diagnoses separately", async () => {
  api.diagnoses.mockResolvedValue({
    data: [
      record("active"),
      {
        ...record("resolved"),
        id: "00000000-0000-4000-8000-000000000002",
      },
    ],
    meta: { page: 1, per_page: 20, total: 2 },
  })

  render(await HealthRecordList({ kind: "diagnosis", page: 1 }))

  expect(api.diagnoses).toHaveBeenCalledWith(
    { patientId: "patient", page: 1, perPage: 20 },
    expect.any(Object)
  )
  expect(screen.getAllByText("Asthma")).toHaveLength(2)
  expect(screen.getByText("active")).toBeTruthy()
  expect(screen.getByText("resolved")).toBeTruthy()
})

it("says when no diagnoses are recorded rather than none exist", async () => {
  api.diagnoses.mockResolvedValue({
    data: [],
    meta: { page: 1, per_page: 20, total: 0 },
  })

  render(await HealthRecordList({ kind: "diagnosis", page: 1 }))
  expect(screen.getByText("No diagnoses recorded")).toBeTruthy()
})

it("offers a retry when the allergy list cannot load", async () => {
  api.participations.mockResolvedValue([])
  render(await HealthRecordList({ kind: "allergy", page: 1 }))
  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("Allergies could not be loaded")).toBeTruthy()
  expect(api.allergies).not.toHaveBeenCalled()
})
