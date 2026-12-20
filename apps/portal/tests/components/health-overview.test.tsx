import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { HealthOverview } from "@/features/patient-profile"

const api = vi.hoisted(() => ({ get: vi.fn(), participations: vi.fn() }))
vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    personalHealth: { profile: { get: api.get } },
  }),
}))
afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

it("reads the active patient's summary and distinguishes limited access from zero records", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  const empty = { complete: true, total: 0, items: [] }
  api.get.mockResolvedValue({
    sections: {
      allergies: { ...empty, total: 1 },
      diagnoses: { ...empty, complete: false },
      reports: { ...empty, total: 2 },
      encounters: empty,
      observations: empty,
    },
  })
  render(await HealthOverview())
  expect(api.get).toHaveBeenCalledWith("patient")
  expect(
    screen.getByRole("heading", { name: "Health at a glance" })
  ).toBeTruthy()
  expect(screen.getByText("1")).toBeTruthy()
  expect(screen.getAllByText("Records on file")).toHaveLength(4)
  expect(screen.getByText("Visible records")).toBeTruthy()
  expect(screen.getByText("Access is limited")).toBeTruthy()
  expect(
    screen.getByRole("link", { name: "View lab reports" }).getAttribute("href")
  ).toBe("/health/lab-reports")
  expect(
    screen
      .getByRole("link", { name: "View medical records" })
      .getAttribute("href")
  ).toBe("/health/records")
})

it("does not fetch clinical data without an active patient", async () => {
  api.participations.mockResolvedValue([])
  render(await HealthOverview())
  expect(api.get).not.toHaveBeenCalled()
  expect(screen.getByRole("alert")).toBeTruthy()
})
