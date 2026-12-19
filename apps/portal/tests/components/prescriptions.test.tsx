import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { PrescriptionList } from "@/features/prescriptions"

const api = vi.hoisted(() => ({
  list: vi.fn(),
  participations: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: vi.fn(), push: vi.fn() }),
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    medicationManagement: { prescriptions: { list: api.list } },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function prescription(overrides: Record<string, unknown> = {}) {
  return {
    id: "prescription-1",
    medication: "Amoxicillin 500mg",
    instructions: "One capsule twice a day for seven days.",
    cancelled: false,
    encounterId: null,
    record: {
      id: "record-1",
      patientId: "patient",
      recordKind: "prescription",
      status: "final",
      sourceKind: "clinician",
      source: null,
      eventAt: "2026-03-10T09:00:00Z",
      recordedAt: "2026-03-10T09:00:00Z",
      workspace: { id: "workspace-1", name: "City Clinic" },
      author: { name: "Dr Asha Roy" },
      version: 1,
      hasContent: true,
    },
    ...overrides,
  }
}

function page(data: unknown[]) {
  return { data, meta: { page: 1, perPage: 20, total: data.length } }
}

it("lists the signed-in patient's own prescriptions", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([prescription()]))

  render(await PrescriptionList({ page: 1 }))

  expect(api.list).toHaveBeenCalledWith({
    patientId: "patient",
    page: 1,
    perPage: 20,
  })
  expect(screen.getByText("Amoxicillin 500mg")).toBeTruthy()
  expect(
    screen.getByText("One capsule twice a day for seven days.")
  ).toBeTruthy()
  expect(screen.getByText("Prescribed")).toBeTruthy()
  expect(screen.getByText("10 Mar 2026")).toBeTruthy()
  expect(screen.getByText("Dr Asha Roy")).toBeTruthy()
  expect(screen.getByText("Active")).toBeTruthy()
})

it("links a linked prescription to its exact visit", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(
    page([prescription({ encounterId: "encounter-synthetic" })])
  )

  render(await PrescriptionList({ page: 1 }))

  expect(
    screen.getByRole("link", { name: "View visit" }).getAttribute("href")
  ).toBe("/health/visits/encounter-synthetic")
})

it("does not read any prescription without an active patient profile", async () => {
  api.participations.mockResolvedValue([])

  render(await PrescriptionList({ page: 1 }))

  expect(api.list).not.toHaveBeenCalled()
  expect(screen.getByRole("alert")).toBeTruthy()
})

it("says there are no prescriptions yet", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([]))

  render(await PrescriptionList({ page: 1 }))

  expect(screen.getByText("No prescriptions yet")).toBeTruthy()
})

it("shows a cancelled prescription as cancelled", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([prescription({ cancelled: true })]))

  render(await PrescriptionList({ page: 1 }))

  expect(screen.getByText("Cancelled")).toBeTruthy()
})

it("reports a failed load", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockRejectedValue(new Error("unavailable"))

  render(await PrescriptionList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
})
