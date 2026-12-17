import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { HealthTimelineList } from "@/features/health-timeline"

const api = vi.hoisted(() => ({ list: vi.fn(), participations: vi.fn() }))
vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    personalHealth: { timeline: { list: api.list } },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function page(data: unknown[], total = data.length, pageNumber = 1) {
  return {
    data,
    meta: { page: pageNumber, perPage: 20, total },
  }
}

function record(overrides: Record<string, unknown> = {}) {
  return {
    record: {
      id: "record-1",
      patientId: "patient",
      recordKind: "diagnosis",
      status: "final",
      sourceKind: "clinician",
      source: null,
      eventAt: "2026-03-04T09:00:00Z",
      recordedAt: "2026-03-04T09:00:00Z",
      workspace: { id: "workspace-1", name: "City Clinic" },
      author: { name: "Dr Asha" },
      version: 1,
      hasContent: true,
    },
    content: {
      id: "content-1",
      encounterId: null,
      codingSystem: null,
      code: null,
      display: "Type 2 diabetes",
      clinicalStatus: "active",
    },
    ...overrides,
  }
}

it("reads the signed-in patient's own timeline", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([record()]))

  render(await HealthTimelineList({ page: 1 }))

  expect(api.list).toHaveBeenCalledWith("patient", {
    recordKind: undefined,
    page: 1,
    perPage: 20,
    from: undefined,
    to: undefined,
  })
  expect(screen.getByText("Type 2 diabetes")).toBeTruthy()
  expect(screen.getByText("Diagnosis")).toBeTruthy()
  expect(screen.getByText(/City Clinic/)).toBeTruthy()
})

it("does not read any timeline without an active patient profile", async () => {
  api.participations.mockResolvedValue([])

  render(await HealthTimelineList({ page: 1 }))

  expect(api.list).not.toHaveBeenCalled()
  expect(screen.getByRole("alert")).toBeTruthy()
})

it("says the timeline is empty rather than that the patient has no records", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([]))

  render(await HealthTimelineList({ page: 1 }))

  expect(screen.getByText("Your timeline is empty")).toBeTruthy()
})

it("marks a record that was entered in error", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(
    page([
      record({
        record: {
          ...record().record,
          status: "entered_in_error",
        },
      }),
    ])
  )

  render(await HealthTimelineList({ page: 1 }))

  expect(screen.getByText("Entered in error")).toBeTruthy()
})
