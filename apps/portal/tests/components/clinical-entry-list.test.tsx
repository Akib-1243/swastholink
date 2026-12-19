import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { ClinicalEntryList } from "@/features/clinical"

const api = vi.hoisted(() => ({
  participations: vi.fn(),
  conditions: vi.fn(),
  procedures: vi.fn(),
  immunizations: vi.fn(),
  carePlans: vi.fn(),
}))

vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    clinical: {
      conditions: { list: api.conditions },
      procedures: { list: api.procedures },
      immunizations: { list: api.immunizations },
      carePlans: { list: api.carePlans },
    },
  }),
}))

type ListOptions = { validate: (payload: unknown) => unknown }

/** Answers like the real client: the page's own validator reads the response. */
const answer =
  (data: readonly unknown[], meta: Record<string, number>) =>
  async (_params: unknown, { validate }: ListOptions) =>
    validate({ data, meta })

const condition = (status: "active" | "resolved" = "active") => ({
  id: "00000000-0000-4000-8000-000000000001",
  display: "Asthma",
  clinicalStatus: status,
  onsetDate: "2019-04-02",
  note: null,
  record: {
    status: "final",
    sourceKind: "clinician",
    source: null,
    eventAt: "2026-01-02T20:30:00Z",
  },
})

beforeEach(() => {
  api.participations
    .mockReset()
    .mockResolvedValue([{ id: "patient", kind: "patient", status: "active" }])
  api.conditions.mockReset()
  api.procedures.mockReset()
  api.immunizations.mockReset()
  api.carePlans.mockReset()
})
afterEach(cleanup)

it("shows the patient's conditions with their onset date", async () => {
  api.conditions.mockImplementation(
    answer([condition()], { page: 1, perPage: 20, total: 1 })
  )

  render(await ClinicalEntryList({ kind: "condition", page: 1 }))

  expect(api.conditions).toHaveBeenCalledWith(
    { patientId: "patient", page: 1, perPage: 20 },
    expect.any(Object)
  )
  expect(screen.getByText("Asthma")).toBeTruthy()
  expect(screen.getByText("Active")).toBeTruthy()
  expect(screen.getByText("Started: 2019-04-02")).toBeTruthy()
  expect(screen.getByText(/3 Jan 2026, 02:30 \(Dhaka\)/)).toBeTruthy()
})

it("shows procedures and immunizations from their own endpoints", async () => {
  api.procedures.mockImplementation(
    answer(
      [
        {
          ...condition(),
          id: "00000000-0000-4000-8000-000000000002",
          display: "Appendectomy",
          note: null,
          onsetDate: null,
        },
      ],
      { page: 1, perPage: 20, total: 1 }
    )
  )
  api.immunizations.mockImplementation(
    answer(
      [
        {
          ...condition(),
          id: "00000000-0000-4000-8000-000000000003",
          display: "Influenza vaccine",
          manufacturer: "Serum Institute",
          onsetDate: null,
          note: null,
        },
      ],
      { page: 1, perPage: 20, total: 1 }
    )
  )

  render(await ClinicalEntryList({ kind: "procedure", page: 1 }))
  expect(screen.getByText("Appendectomy")).toBeTruthy()

  cleanup()
  render(await ClinicalEntryList({ kind: "immunization", page: 1 }))
  expect(screen.getByText("Influenza vaccine")).toBeTruthy()
  expect(screen.getByText("Manufacturer: Serum Institute")).toBeTruthy()
})

it("shows care plans with their goal and period", async () => {
  api.carePlans.mockImplementation(
    answer(
      [
        {
          id: "00000000-0000-4000-8000-000000000004",
          title: "Diabetes management plan",
          goalText: "Keep blood sugar below 8",
          startsOn: "2026-01-01",
          endsOn: "2026-06-30",
          record: {
            status: "final",
            sourceKind: "clinician",
            source: null,
            eventAt: "2026-01-02T20:30:00Z",
          },
        },
      ],
      { page: 1, perPage: 20, total: 1 }
    )
  )

  render(await ClinicalEntryList({ kind: "care_plan", page: 1 }))

  expect(api.carePlans).toHaveBeenCalledWith(
    { patientId: "patient", page: 1, perPage: 20 },
    expect.any(Object)
  )
  expect(screen.getByText("Diabetes management plan")).toBeTruthy()
  expect(screen.getByText("Keep blood sugar below 8")).toBeTruthy()
  expect(screen.getByText("2026-01-01 to 2026-06-30")).toBeTruthy()
})

it("says when no conditions are recorded rather than none exist", async () => {
  api.conditions.mockImplementation(
    answer([], { page: 1, perPage: 20, total: 0 })
  )

  render(await ClinicalEntryList({ kind: "condition", page: 1 }))
  expect(screen.getByText("No conditions recorded")).toBeTruthy()
})

it("does not say none are recorded on a page past the end", async () => {
  api.conditions.mockImplementation(
    answer([], { page: 9, perPage: 20, total: 22 })
  )

  render(await ClinicalEntryList({ kind: "condition", page: 9 }))
  expect(screen.queryByText("No conditions recorded")).toBeNull()
  expect(
    screen
      .getByRole("link", { name: "Return to first page" })
      .getAttribute("href")
  ).toBe("/health/conditions")
})

it("returns to the selected clinical list when its page is empty", async () => {
  api.carePlans.mockImplementation(
    answer([], { page: 2, perPage: 20, total: 20 })
  )

  render(await ClinicalEntryList({ kind: "care_plan", page: 2 }))

  expect(
    screen
      .getByRole("link", { name: "Return to first page" })
      .getAttribute("href")
  ).toBe("/health/care-plans")
})

it("offers a retry when the condition list cannot load", async () => {
  api.participations.mockResolvedValue([])
  render(await ClinicalEntryList({ kind: "condition", page: 1 }))
  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("Conditions could not be loaded")).toBeTruthy()
  expect(api.conditions).not.toHaveBeenCalled()
})
