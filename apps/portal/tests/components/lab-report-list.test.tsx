import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { LabReportList } from "@/features/diagnostics"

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

const report = (
  id: string,
  title: string,
  reportStatus: "preliminary" | "final",
  recordStatus: "final" | "amended" | "entered_in_error" = "final"
) => ({
  id,
  title,
  reportStatus,
  issuedAt: "2026-01-02T20:30:00Z",
  record: { patientId: "patient", status: recordStatus },
})

beforeEach(() => {
  api.participations
    .mockReset()
    .mockResolvedValue([{ id: "patient", kind: "patient", status: "active" }])
  api.list.mockReset()
  api.getById.mockReset()
})

afterEach(cleanup)

it("shows the patient's own preliminary and final reports", async () => {
  api.list.mockResolvedValue({
    data: [
      report("00000000-0000-4000-8000-000000000001", "Blood count", "final"),
      report(
        "00000000-0000-4000-8000-000000000002",
        "Liver panel",
        "preliminary"
      ),
    ],
    hasNext: true,
  })

  render(await LabReportList({ page: 1 }))

  expect(api.list).toHaveBeenCalledWith(
    { patientId: "patient", page: 1, perPage: 20 },
    expect.any(Object)
  )
  expect(screen.getByText("Blood count")).toBeTruthy()
  expect(screen.getByText("Liver panel")).toBeTruthy()
  expect(screen.getByText("Final")).toBeTruthy()
  expect(screen.getByText("Preliminary")).toBeTruthy()
  expect(screen.getAllByText("Report date: 3 Jan 2026")).toHaveLength(2)
  expect(
    screen
      .getAllByRole("link", { name: "View report" })
      .map((link) => link.getAttribute("href"))
  ).toEqual([
    "/health/lab-reports/00000000-0000-4000-8000-000000000001",
    "/health/lab-reports/00000000-0000-4000-8000-000000000002",
  ])
  expect(screen.getByRole("link", { name: "Next" }).getAttribute("href")).toBe(
    "/health/lab-reports?page=2"
  )
})

it("marks corrected reports and reports entered in error", async () => {
  api.list.mockResolvedValue({
    data: [
      report(
        "00000000-0000-4000-8000-000000000001",
        "Wrong report",
        "final",
        "entered_in_error"
      ),
      report(
        "00000000-0000-4000-8000-000000000002",
        "Corrected one",
        "final",
        "amended"
      ),
    ],
    hasNext: false,
  })

  render(await LabReportList({ page: 1 }))

  expect(screen.getByText("Entered in error")).toBeTruthy()
  expect(screen.getByText("Corrected")).toBeTruthy()
  // A report entered in error must not read as a final result.
  expect(screen.getAllByText("Final")).toHaveLength(1)
})

it("offers the previous page and hides next on the last page", async () => {
  api.list.mockResolvedValue({
    data: [
      report("00000000-0000-4000-8000-000000000001", "Blood count", "final"),
    ],
    hasNext: false,
  })

  render(await LabReportList({ page: 2 }))

  expect(api.list).toHaveBeenCalledWith(
    { patientId: "patient", page: 2, perPage: 20 },
    expect.any(Object)
  )
  expect(
    screen.getByRole("link", { name: "Previous" }).getAttribute("href")
  ).toBe("/health/lab-reports?page=1")
  expect(screen.queryByRole("link", { name: "Next" })).toBeNull()
})

it("shows an empty state when the patient has no reports", async () => {
  api.list.mockResolvedValue({ data: [], hasNext: false })

  render(await LabReportList({ page: 1 }))

  expect(screen.getByText("No lab reports found")).toBeTruthy()
  expect(
    screen.getByText("No lab reports are available for your account yet.")
  ).toBeTruthy()
  expect(
    screen.queryByRole("navigation", { name: "Lab report pages" })
  ).toBeNull()
})

it("offers another try when reports cannot be loaded", async () => {
  api.list.mockRejectedValue(new Error("offline"))

  render(await LabReportList({ page: 2 }))

  expect(screen.getByRole("alert").textContent).toContain(
    "Lab reports could not be loaded"
  )
  expect(
    screen.getByRole("link", { name: "Try again" }).getAttribute("href")
  ).toBe("/health/lab-reports?page=2")
})

it("does not ask for reports when the account has no patient profile", async () => {
  api.participations.mockResolvedValue([])

  render(await LabReportList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(api.list).not.toHaveBeenCalled()
})
