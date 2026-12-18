import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { AppointmentList } from "@/features/appointments"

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
    careDelivery: { appointments: { list: api.list } },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function appointment(overrides: Record<string, unknown> = {}) {
  return {
    id: "appointment-1",
    version: 3,
    patientId: "patient",
    status: "confirmed",
    startsAt: "2099-01-15T10:00:00Z",
    booked: true,
    available: false,
    ...overrides,
  }
}

function page(data: unknown[], total = data.length) {
  return { data, meta: { page: 1, perPage: 20, total } }
}

const show = async (props: {
  page: number
  status?: string
  upcoming?: boolean
  basePath?: string
}) =>
  render(
    <QueryClientProvider client={new QueryClient()}>
      {await AppointmentList(props)}
    </QueryClientProvider>
  )

it("lists the signed-in patient's own appointments", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([appointment()]))

  await show({ page: 1 })

  expect(api.list).toHaveBeenCalledWith({
    patientId: "patient",
    page: 1,
    perPage: 20,
    status: undefined,
    upcoming: undefined,
  })
  expect(screen.getByText("Confirmed")).toBeTruthy()
})

it("does not read any appointment without an active patient profile", async () => {
  api.participations.mockResolvedValue([])

  await show({ page: 1 })

  expect(api.list).not.toHaveBeenCalled()
  expect(screen.getByRole("alert")).toBeTruthy()
})

it("passes the requested status and page to the API", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([]))

  await show({ page: 2, status: "pending" })

  expect(api.list).toHaveBeenCalledWith({
    patientId: "patient",
    page: 2,
    perPage: 20,
    status: "pending",
    upcoming: undefined,
  })
})

it("says there are no appointments yet", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([]))

  await show({ page: 1 })

  expect(screen.getByText("No appointments yet")).toBeTruthy()
})

it("offers a way back to the first page when a later page is empty", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([]))

  await show({ page: 3 })

  expect(screen.getByText("Nothing on this page")).toBeTruthy()
})

it("shows a cancelled appointment as past and offers no actions", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(
    page([appointment({ status: "cancelled", startsAt: "2020-01-15T10:00:00Z" })])
  )

  await show({ page: 1 })

  expect(screen.getByText("Cancelled")).toBeTruthy()
  expect(screen.getByText("This visit was cancelled.")).toBeTruthy()
  expect(
    screen.queryByRole("button", { name: "Cancel" })
  ).toBeNull()
})

it("shows a pending appointment with a confirm action", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([appointment({ status: "pending" })]))

  await show({ page: 1 })

  expect(screen.getByText("Awaiting confirmation")).toBeTruthy()
  expect(screen.getByRole("button", { name: "Confirm" })).toBeTruthy()
})

it("reports a failed load", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockRejectedValue(new Error("unavailable"))

  await show({ page: 1 })

  expect(screen.getByRole("alert")).toBeTruthy()
})

it("asks the API for upcoming appointments only", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([appointment()]))

  await show({ page: 1, upcoming: true, basePath: "/appointments/upcoming" })

  expect(api.list).toHaveBeenCalledWith({
    patientId: "patient",
    page: 1,
    perPage: 20,
    status: undefined,
    upcoming: true,
  })
})

it("says there are no upcoming appointments", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([]))

  await show({ page: 1, upcoming: true, basePath: "/appointments/upcoming" })

  expect(screen.getByText("No upcoming appointments")).toBeTruthy()
})

it("pages through upcoming appointments under their own path", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(
    page([appointment()], 40)
  )

  await show({ page: 1, upcoming: true, basePath: "/appointments/upcoming" })

  expect(screen.getByText("Page 1 of 2")).toBeTruthy()
  expect(
    screen.getByRole("link", { name: "Go to next page" }).getAttribute("href")
  ).toBe("/appointments/upcoming?page=2")
})

it("returns to the upcoming first page when a later upcoming page is empty", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([]))

  await show({ page: 4, upcoming: true, basePath: "/appointments/upcoming" })

  expect(
    screen
      .getByRole("link", { name: "Return to first page" })
      .getAttribute("href")
  ).toBe("/appointments/upcoming")
})
