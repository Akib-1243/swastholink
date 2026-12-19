import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { AppointmentList } from "@/features/appointments"

const api = vi.hoisted(() => ({ mine: vi.fn() }))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: vi.fn(), push: vi.fn() }),
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    careDelivery: { slots: { mine: api.mine } },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function appointment(overrides: Record<string, unknown> = {}) {
  return {
    id: "00000000-0000-4000-8000-000000000001",
    version: 3,
    status: "confirmed",
    startsAt: "2099-01-15T10:00:00Z",
    endsAt: "2099-01-15T10:15:00Z",
    visitMode: "in_person",
    visitType: "first",
    serialNumber: 1,
    reason: null,
    feeMinor: null,
    currency: null,
    cancelReasonCode: null,
    cancelledAt: null,
    rescheduledFromId: null,
    professionalId: "00000000-0000-4000-8000-000000000009",
    professionalName: "Dr. Synthetic",
    professionalSlug: null,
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
  past?: boolean
  basePath?: string
}) =>
  render(
    <QueryClientProvider client={new QueryClient()}>
      {await AppointmentList(props)}
    </QueryClientProvider>
  )

it("lists the signed-in patient's own appointments without sending a patient id", async () => {
  api.mine.mockResolvedValue(page([appointment()]))

  await show({ page: 1 })

  expect(api.mine).toHaveBeenCalledWith({
    page: 1,
    perPage: 20,
    status: undefined,
    when: undefined,
  })
  expect(screen.getByText("Confirmed")).toBeTruthy()
  expect(screen.getByText(/Dr\. Synthetic/)).toBeTruthy()
  expect(
    screen.getByRole("link", { name: "View or change" }).getAttribute("href")
  ).toBe("/appointments/00000000-0000-4000-8000-000000000001")
})

it("passes the requested status and page to the API", async () => {
  api.mine.mockResolvedValue(page([]))

  await show({ page: 2, status: "requested" })

  expect(api.mine).toHaveBeenCalledWith({
    page: 2,
    perPage: 20,
    status: "requested",
    when: undefined,
  })
})

it("says there are no appointments yet", async () => {
  api.mine.mockResolvedValue(page([]))

  await show({ page: 1 })

  expect(screen.getByText("No appointments yet")).toBeTruthy()
})

it("offers a way back to the first page when a later page is empty", async () => {
  api.mine.mockResolvedValue(page([]))

  await show({ page: 3 })

  expect(screen.getByText("Nothing on this page")).toBeTruthy()
})

it("shows a moved appointment as closed and offers no cancel", async () => {
  api.mine.mockResolvedValue(
    page([
      appointment({
        status: "cancelled",
        cancelReasonCode: "rescheduled",
        startsAt: "2099-01-15T10:00:00Z",
      }),
    ])
  )

  await show({ page: 1 })

  expect(screen.getByText("Cancelled")).toBeTruthy()
  expect(screen.getByText(/Moved to another time\./)).toBeTruthy()
  expect(
    screen.queryByRole("button", { name: "Cancel appointment" })
  ).toBeNull()
})

it("shows a request awaiting the doctor, which the patient can cancel but not confirm", async () => {
  api.mine.mockResolvedValue(page([appointment({ status: "requested" })]))

  await show({ page: 1 })

  expect(screen.getByText("Awaiting confirmation")).toBeTruthy()
  expect(
    screen.getByRole("button", { name: "Cancel appointment" })
  ).toBeTruthy()
  expect(screen.queryByRole("button", { name: "Confirm" })).toBeNull()
})

it("labels a declined request", async () => {
  api.mine.mockResolvedValue(
    page([
      appointment({ status: "declined", startsAt: "2020-01-15T10:00:00Z" }),
    ])
  )

  await show({ page: 1, past: true, basePath: "/appointments/past" })

  expect(screen.getByText("Declined")).toBeTruthy()
  expect(api.mine).toHaveBeenCalledWith(
    expect.objectContaining({ when: "past" })
  )
})

it("reports a failed load", async () => {
  api.mine.mockRejectedValue(new Error("unavailable"))

  await show({ page: 1 })

  expect(screen.getByRole("alert")).toBeTruthy()
})

it("asks the API for upcoming appointments only", async () => {
  api.mine.mockResolvedValue(page([appointment()]))

  await show({ page: 1, upcoming: true, basePath: "/appointments/upcoming" })

  expect(api.mine).toHaveBeenCalledWith({
    page: 1,
    perPage: 20,
    status: undefined,
    when: "upcoming",
  })
})

it("says there are no upcoming or past appointments", async () => {
  api.mine.mockResolvedValue(page([]))

  await show({ page: 1, upcoming: true, basePath: "/appointments/upcoming" })
  expect(screen.getByText("No upcoming appointments")).toBeTruthy()
  cleanup()

  await show({ page: 1, past: true, basePath: "/appointments/past" })
  expect(screen.getByText("No past appointments")).toBeTruthy()
})

it("pages through upcoming appointments under their own path", async () => {
  api.mine.mockResolvedValue(page([appointment()], 40))

  await show({ page: 1, upcoming: true, basePath: "/appointments/upcoming" })

  expect(screen.getByText("Page 1 of 2")).toBeTruthy()
  expect(
    screen.getByRole("link", { name: "Go to next page" }).getAttribute("href")
  ).toBe("/appointments/upcoming?page=2")
})

it("returns to the upcoming first page when a later upcoming page is empty", async () => {
  api.mine.mockResolvedValue(page([]))

  await show({ page: 4, upcoming: true, basePath: "/appointments/upcoming" })

  expect(
    screen
      .getByRole("link", { name: "Return to first page" })
      .getAttribute("href")
  ).toBe("/appointments/upcoming")
})
