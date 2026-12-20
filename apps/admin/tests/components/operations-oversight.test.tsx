import { ApiError } from "@swastholink/api-client"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { OperationsOversight } from "@/features/operations"

const api = vi.hoisted(() => ({
  appointments: vi.fn(),
  bookings: vi.fn(),
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: { careDelivery: { oversight: api } },
}))

const meta = { page: 1, perPage: 20, total: 1 }

beforeEach(() => {
  vi.resetAllMocks()
  api.appointments.mockResolvedValue({
    data: [
      {
        id: "a1",
        status: "requested",
        startsAt: "2099-01-15T11:00:00Z",
        visitMode: "in_person",
        cancelReasonCode: null,
        workspaceId: "w1",
        workspaceName: "Synthetic Clinic",
        professionalName: "Dr. Synthetic",
        createdAt: null,
        updatedAt: null,
      },
    ],
    meta,
  })
  api.bookings.mockResolvedValue({
    data: [
      {
        id: "b1",
        status: "confirmed",
        workspaceId: "w1",
        workspaceName: "Synthetic Lab",
        serviceOfferingId: "o1",
        appointmentId: null,
        createdAt: "2026-12-19T09:00:00Z",
        updatedAt: null,
      },
    ],
    meta,
  })
})
afterEach(cleanup)

it("lists appointments and bookings across workspaces without any change controls", async () => {
  render(<OperationsOversight />)

  expect(
    await screen.findByText(/Synthetic Clinic · Dr\. Synthetic/)
  ).toBeTruthy()
  expect(await screen.findByText("Synthetic Lab")).toBeTruthy()
  expect(
    screen.getByText("Requested", { selector: "[data-slot=badge]" })
  ).toBeTruthy()
  expect(api.appointments).toHaveBeenCalledWith({ page: 1 })
  expect(api.bookings).toHaveBeenCalledWith({ page: 1 })
  expect(screen.queryByRole("button", { name: /cancel|confirm/i })).toBeNull()
})

it("filters appointments by status", async () => {
  render(<OperationsOversight />)
  await screen.findByText(/Synthetic Clinic/)

  fireEvent.change(
    screen.getByLabelText("Status", { selector: "#appointment-status" }),
    {
      target: { value: "declined" },
    }
  )

  await waitFor(() =>
    expect(api.appointments).toHaveBeenLastCalledWith({
      page: 1,
      status: "declined",
    })
  )
})

it("asks for the password again when access is refused", async () => {
  api.appointments.mockRejectedValue(new ApiError(403))

  render(<OperationsOversight />)

  expect(
    await screen.findByText("Confirm your password to refresh access.")
  ).toBeTruthy()
})
