import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { ClinicalEntryDetail } from "@/features/clinical"

const api = vi.hoisted(() => ({
  participations: vi.fn(),
  carePlans: vi.fn(),
}))

vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    clinical: {
      carePlans: { getById: api.carePlans },
    },
  }),
}))

type GetOptions = { validate: (payload: unknown) => unknown }

const carePlan = {
  id: "00000000-0000-4000-8000-000000000001",
  title: "Diabetes management plan",
  goalText: "Keep blood sugar below 8",
  startsOn: "2026-01-01",
  endsOn: "2026-06-30",
  record: {
    id: "00000000-0000-4000-8000-000000000002",
    status: "final",
    version: 1,
    eventAt: "2026-01-02T20:30:00Z",
    sourceKind: "clinician",
    source: null,
    author: { name: "Dr Ada" },
    workspace: { id: "00000000-0000-4000-8000-000000000003", name: "City Clinic" },
  },
}

beforeEach(() => {
  api.participations
    .mockReset()
    .mockResolvedValue([{ id: "patient", kind: "patient", status: "active" }])
  api.carePlans.mockReset()
})
afterEach(cleanup)

it("shows one care plan with its goal, period and care team", async () => {
  api.carePlans.mockImplementation(
    async (_id: string, { validate }: GetOptions) => validate(carePlan)
  )

  render(await ClinicalEntryDetail({ kind: "care_plan", id: carePlan.id }))

  expect(api.carePlans).toHaveBeenCalledWith(
    carePlan.id,
    expect.any(Object)
  )
  expect(screen.getByRole("heading", { name: "Diabetes management plan" })).toBeTruthy()
  expect(screen.getByText("Keep blood sugar below 8")).toBeTruthy()
  expect(screen.getByText("2026-01-01 to 2026-06-30")).toBeTruthy()
  expect(screen.getByText("City Clinic")).toBeTruthy()
  expect(screen.getByText(/3 Jan 2026, 02:30 \(Dhaka\)/)).toBeTruthy()
  expect(
    screen
      .getByRole("link", { name: "Back to the list" })
      .getAttribute("href")
  ).toBe("/health/care-plans")
})

it("offers a retry when the care plan cannot load", async () => {
  api.participations.mockResolvedValue([])
  render(await ClinicalEntryDetail({ kind: "care_plan", id: carePlan.id }))
  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("This entry could not be loaded")).toBeTruthy()
  expect(
    screen
      .getByRole("link", { name: "Back to the list" })
      .getAttribute("href")
  ).toBe("/health/care-plans")
  expect(api.carePlans).not.toHaveBeenCalled()
})
