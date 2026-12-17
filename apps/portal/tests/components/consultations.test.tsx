import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { ConsultationList } from "@/features/consultations"

const api = vi.hoisted(() => ({
  list: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: vi.fn(), push: vi.fn() }),
}))
vi.mock("@/lib/clinical/patient-context", () => ({
  getOwnPatientId: async () => "patient",
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    careDelivery: { consultations: { list: api.list } },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function consultation(overrides: Record<string, unknown> = {}) {
  return {
    id: "consultation-1",
    version: 1,
    patientId: "patient",
    appointmentId: null,
    modality: "in_person",
    status: "completed",
    createdAt: "2026-03-10T09:00:00Z",
    workspaceId: "workspace-1",
    encounterId: "encounter-1",
    ...overrides,
  }
}

function page(data: unknown[]) {
  return { data, meta: { page: 1, perPage: 20, total: data.length } }
}

it("lists the signed-in user's own consultations", async () => {
  api.list.mockResolvedValue(page([consultation()]))

  render(await ConsultationList({ page: 1 }))

  expect(api.list).toHaveBeenCalledWith({
    patientId: "patient",
    page: 1,
    perPage: 20,
  })
  expect(screen.getByText("In person")).toBeTruthy()
  expect(screen.getByText("completed")).toBeTruthy()
  expect(screen.getByText(/Recorded 10 Mar 2026/)).toBeTruthy()
  expect(
    screen
      .getByRole("link", { name: "View consultation details" })
      .getAttribute("href")
  ).toBe("/consultations/consultation-1")
})

it("says there are no consultations yet", async () => {
  api.list.mockResolvedValue(page([]))

  render(await ConsultationList({ page: 1 }))

  expect(screen.getByText("No consultations yet")).toBeTruthy()
})

it("offers a way back to the first page when a later page is empty", async () => {
  api.list.mockResolvedValue(page([]))

  render(await ConsultationList({ page: 3 }))

  expect(screen.getByText("Nothing on this page")).toBeTruthy()
})

it("names an unknown modality as it arrives", async () => {
  api.list.mockResolvedValue(page([consultation({ modality: "telepathy" })]))

  render(await ConsultationList({ page: 1 }))

  expect(screen.getByText("telepathy")).toBeTruthy()
})

it("reports a failed load", async () => {
  api.list.mockRejectedValue(new Error("unavailable"))

  render(await ConsultationList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
})
