import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { BookingList, OrderList } from "@/features/healthcare-access"

const api = vi.hoisted(() => ({
  participations: vi.fn(),
  bookings: vi.fn(),
  orders: vi.fn(),
}))

vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    healthcareAccess: {
      bookings: { list: api.bookings },
      orders: { list: api.orders },
    },
  }),
}))

type ListOptions = { validate: (payload: unknown) => unknown }

/** Answers like the real client: the page's own validator reads the response. */
const answer =
  (data: readonly unknown[], meta: Record<string, number>) =>
  async (_params: unknown, { validate }: ListOptions) =>
    validate({ data, meta })

const booking = (overrides: Record<string, unknown> = {}) => ({
  id: "00000000-0000-4000-8000-000000000001",
  version: 1,
  patientId: "00000000-0000-4000-8000-0000000000aa",
  workspaceId: "00000000-0000-4000-8000-0000000000bb",
  serviceOfferingId: "00000000-0000-4000-8000-0000000000cc",
  appointmentId: null,
  status: "pending",
  patientNote: "Morning appointment please",
  createdAt: "2026-03-04T10:00:00Z",
  ...overrides,
})

const order = (overrides: Record<string, unknown> = {}) => ({
  id: "00000000-0000-4000-8000-000000000002",
  version: 1,
  patientId: "00000000-0000-4000-8000-0000000000aa",
  workspaceId: "00000000-0000-4000-8000-0000000000bb",
  orderedAt: "2026-03-04T10:00:00Z",
  currency: "BDT",
  totalMinor: 305000,
  status: "placed",
  items: [
    {
      id: "00000000-0000-4000-8000-0000000000dd",
      serviceId: null,
      description: "Consultation",
      quantity: 2,
      unitPriceMinor: 150000,
      totalMinor: 300000,
    },
  ],
  createdAt: "2026-03-04T10:00:00Z",
  ...overrides,
})

beforeEach(() => {
  api.participations
    .mockReset()
    .mockResolvedValue([{ id: "patient", kind: "patient", status: "active" }])
  api.bookings.mockReset()
  api.orders.mockReset()
})
afterEach(cleanup)

it("lists the patient's own bookings with their status", async () => {
  api.bookings.mockImplementation(
    answer([booking()], { page: 1, perPage: 20, total: 1 })
  )

  render(await BookingList({ page: 1 }))

  expect(api.bookings).toHaveBeenCalledWith(
    { page: 1, perPage: 20 },
    expect.any(Object)
  )
  expect(screen.getByText("Awaiting confirmation")).toBeTruthy()
  expect(screen.getByText("Morning appointment please")).toBeTruthy()
})

it("says when there are no bookings yet", async () => {
  api.bookings.mockImplementation(
    answer([], { page: 1, perPage: 20, total: 0 })
  )

  render(await BookingList({ page: 1 }))
  expect(screen.getByText("No bookings yet")).toBeTruthy()
})

it("does not say there are no bookings on a page past the end", async () => {
  api.bookings.mockImplementation(
    answer([], { page: 9, perPage: 20, total: 22 })
  )

  render(await BookingList({ page: 9 }))
  expect(screen.queryByText("No bookings yet")).toBeNull()
  expect(
    screen
      .getByRole("link", { name: "Return to first page" })
      .getAttribute("href")
  ).toBe("/bookings")
})

it("offers a retry when the booking list cannot load", async () => {
  api.participations.mockResolvedValue([])

  render(await BookingList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("Your bookings could not be loaded")).toBeTruthy()
  expect(api.bookings).not.toHaveBeenCalled()
})

it("lists the patient's orders with their total and lines", async () => {
  api.orders.mockImplementation(
    answer([order()], { page: 1, perPage: 20, total: 1 })
  )

  render(await OrderList({ page: 1 }))

  expect(api.orders).toHaveBeenCalledWith(
    { page: 1, perPage: 20 },
    expect.any(Object)
  )
  expect(screen.getByText("Placed")).toBeTruthy()
  expect(screen.getByText(/3,050\.00/)).toBeTruthy()
  expect(screen.getByText(/1 line/)).toBeTruthy()
})

it("says when there are no orders yet", async () => {
  api.orders.mockImplementation(answer([], { page: 1, perPage: 20, total: 0 }))

  render(await OrderList({ page: 1 }))
  expect(screen.getByText("No orders yet")).toBeTruthy()
})

it("offers a retry when the order list cannot load", async () => {
  api.participations.mockResolvedValue([])

  render(await OrderList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("Your orders could not be loaded")).toBeTruthy()
  expect(api.orders).not.toHaveBeenCalled()
})
