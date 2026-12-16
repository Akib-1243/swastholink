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

type ListOptions = { validate: (payload: unknown) => unknown }

/** Answers like the real client: the page's own validator reads the response. */
const answer =
  (data: readonly unknown[], meta: Record<string, number>) =>
  async (_params: unknown, { validate }: ListOptions) =>
    validate({ data, meta })

const record = (
  status: "active" | "resolved" = "active",
  recordStatus = "final"
) => ({
  id: "00000000-0000-4000-8000-000000000001",
  display: "Asthma",
  clinicalStatus: status,
  record: {
    status: recordStatus,
    sourceKind: "clinician",
    source: null,
    eventAt: "2026-01-02T20:30:00Z",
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
  api.diagnoses.mockImplementation(
    answer(
      [
        record("active"),
        {
          ...record("resolved"),
          id: "00000000-0000-4000-8000-000000000002",
        },
      ],
      { page: 1, perPage: 20, total: 2 }
    )
  )

  render(await HealthRecordList({ kind: "diagnosis", page: 1 }))

  expect(api.diagnoses).toHaveBeenCalledWith(
    { patientId: "patient", page: 1, perPage: 20 },
    expect.any(Object)
  )
  expect(screen.getAllByText("Asthma")).toHaveLength(2)
  expect(screen.getByText("Active")).toBeTruthy()
  expect(screen.getByText("Resolved")).toBeTruthy()
  expect(screen.getAllByText(/3 Jan 2026, 02:30 \(Dhaka\)/)).toHaveLength(2)
  expect(screen.queryByText("Entered in error")).toBeNull()
})

it("marks corrected entries and entries made in error", async () => {
  api.diagnoses.mockImplementation(
    answer(
      [
        record("active", "entered_in_error"),
        {
          ...record("active", "amended"),
          id: "00000000-0000-4000-8000-000000000002",
        },
      ],
      { page: 1, perPage: 20, total: 2 }
    )
  )

  render(await HealthRecordList({ kind: "diagnosis", page: 1 }))

  expect(screen.getByText("Entered in error")).toBeTruthy()
  expect(screen.getByText("Corrected")).toBeTruthy()
  // An entry made in error must not read as a current condition.
  expect(screen.getAllByText("Active")).toHaveLength(1)
})

it("shows the patient's allergies", async () => {
  api.allergies.mockImplementation(
    answer(
      [
        {
          ...record("active"),
          substance: "Penicillin",
          reaction: null,
          criticality: null,
        },
      ],
      { page: 1, perPage: 20, total: 1 }
    )
  )

  render(await HealthRecordList({ kind: "allergy", page: 1 }))
  expect(screen.getByText("Penicillin")).toBeTruthy()
})

it("says when no diagnoses are recorded rather than none exist", async () => {
  api.diagnoses.mockImplementation(
    answer([], { page: 1, perPage: 20, total: 0 })
  )

  render(await HealthRecordList({ kind: "diagnosis", page: 1 }))
  expect(screen.getByText("No diagnoses recorded")).toBeTruthy()
})

it("does not say none are recorded on a page past the end", async () => {
  api.diagnoses.mockImplementation(
    answer([], { page: 9, perPage: 20, total: 22 })
  )

  render(await HealthRecordList({ kind: "diagnosis", page: 9 }))
  expect(screen.queryByText("No diagnoses recorded")).toBeNull()
  expect(
    screen
      .getByRole("link", { name: "Return to first page" })
      .getAttribute("href")
  ).toBe("/health/diagnoses")
})

it("offers a retry when the allergy list cannot load", async () => {
  api.participations.mockResolvedValue([])
  render(await HealthRecordList({ kind: "allergy", page: 1 }))
  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("Allergies could not be loaded")).toBeTruthy()
  expect(api.allergies).not.toHaveBeenCalled()
})
