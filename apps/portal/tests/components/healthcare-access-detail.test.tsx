import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { BookingDetail, OrderDetail } from "@/features/healthcare-access"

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
      bookings: { getById: api.bookings },
      orders: { getById: api.orders },
    },
  }),
}))

type ReadOptions = { validate: (payload: unknown) => unknown }

/** Answers like the real client: the page's own validator reads the response. */
const answer =
  (payload: unknown) =>
  async (_id: unknown, { validate }: ReadOptions) =>
    validate(payload)

beforeEach(() => {
  api.participations
    .mockReset()
    .mockResolvedValue([{ id: "patient", kind: "patient", status: "active" }])
  api.bookings.mockReset()
  api.orders.mockReset()
})
afterEach(cleanup)

it("shows one booking with the provider it names", async () => {
  api.bookings.mockImplementation(
    answer({
      id: "00000000-0000-4000-8000-000000000001",
      version: 1,
      patientId: "00000000-0000-4000-8000-0000000000aa",
      workspaceId: "00000000-0000-4000-8000-0000000000bb",
      serviceOfferingId: "00000000-0000-4000-8000-0000000000cc",
      appointmentId: null,
      status: "confirmed",
      patientNote: "Prefer the afternoon",
      createdAt: "2026-03-04T10:00:00Z",
    })
  )

  render(await BookingDetail({ id: "booking-1" }))

  expect(screen.getByText("Confirmed")).toBeTruthy()
  expect(screen.getByText("Prefer the afternoon")).toBeTruthy()
  expect(
    screen.getByText("00000000-0000-4000-8000-0000000000bb")
  ).toBeTruthy()
})

it("says a booking could not be loaded when the read fails", async () => {
  api.participations.mockResolvedValue([])

  render(await BookingDetail({ id: "booking-1" }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("This booking could not be loaded")).toBeTruthy()
})

it("shows one order with each of its lines", async () => {
  api.orders.mockImplementation(
    answer({
      id: "00000000-0000-4000-8000-000000000002",
      version: 1,
      patientId: "00000000-0000-4000-8000-0000000000aa",
      workspaceId: "00000000-0000-4000-8000-0000000000bb",
      orderedAt: "2026-03-04T10:00:00Z",
      currency: "BDT",
      totalMinor: 305000,
      status: "fulfilled",
      items: [
        {
          id: "00000000-0000-4000-8000-0000000000dd",
          serviceId: null,
          description: "Consultation",
          quantity: 2,
          unitPriceMinor: 150000,
          totalMinor: 300000,
        },
        {
          id: "00000000-0000-4000-8000-0000000000de",
          serviceId: null,
          description: "Report copy",
          quantity: 1,
          unitPriceMinor: 5000,
          totalMinor: 5000,
        },
      ],
      createdAt: "2026-03-04T10:00:00Z",
    })
  )

  render(await OrderDetail({ id: "order-1" }))

  expect(screen.getByText("Fulfilled")).toBeTruthy()
  expect(screen.getByText("2 lines")).toBeTruthy()
  expect(screen.getByText("Consultation × 2")).toBeTruthy()
  expect(screen.getByText("Report copy × 1")).toBeTruthy()
})

it("says an order could not be loaded when the read fails", async () => {
  api.participations.mockResolvedValue([])

  render(await OrderDetail({ id: "order-1" }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("This order could not be loaded")).toBeTruthy()
})
