import { ApiError } from "@swastholink/api-client"
import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import type { ReactNode } from "react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { AppointmentDetail } from "@/features/appointments"

const api = vi.hoisted(() => ({
  getMine: vi.fn(),
  listForProfessional: vi.fn(),
  updateMine: vi.fn(),
  rescheduleMine: vi.fn(),
  cancelMine: vi.fn(),
}))
const router = vi.hoisted(() => ({ refresh: vi.fn(), push: vi.fn() }))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => router,
  notFound: () => {
    throw new Error("NEXT_NOT_FOUND")
  },
}))
vi.mock("nextjs-toploader/app", () => ({
  useRouter: () => router,
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    careDelivery: {
      slots: {
        getMine: api.getMine,
        listForProfessional: api.listForProfessional,
      },
    },
  }),
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: {
    careDelivery: {
      slots: {
        updateMine: api.updateMine,
        rescheduleMine: api.rescheduleMine,
        cancelMine: api.cancelMine,
      },
    },
  },
}))

const ID = "00000000-0000-4000-8000-000000000001"
const NEW_ID = "00000000-0000-4000-8000-000000000002"
const SLOT = "00000000-0000-4000-8000-000000000003"

function appointment(overrides: Record<string, unknown> = {}) {
  return {
    id: ID,
    version: 2,
    status: "confirmed",
    startsAt: "2099-01-15T10:00:00Z",
    endsAt: "2099-01-15T10:15:00Z",
    visitMode: "in_person",
    visitType: "first",
    serialNumber: 4,
    reason: "cough",
    feeMinor: 80000,
    currency: "BDT",
    cancelReasonCode: null,
    cancelledAt: null,
    rescheduledFromId: null,
    professionalId: "00000000-0000-4000-8000-000000000009",
    professionalName: "Dr. Synthetic",
    professionalSlug: null,
    ...overrides,
  }
}

beforeEach(() => {
  api.listForProfessional.mockResolvedValue({
    data: [
      {
        id: SLOT,
        professionalId: "00000000-0000-4000-8000-000000000009",
        startsAt: "2099-01-15T11:00:00Z",
        endsAt: "2099-01-15T11:15:00Z",
        available: 1,
      },
    ],
    meta: { page: 1, perPage: 50, total: 1 },
  })
})

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

async function show(): Promise<void> {
  const tree: ReactNode = await AppointmentDetail({ appointmentId: ID })
  render(
    <QueryClientProvider client={new QueryClient()}>{tree}</QueryClientProvider>
  )
}

it("shows the patient's own appointment with what they may change", async () => {
  api.getMine.mockResolvedValue(appointment())

  await show()

  expect(api.getMine).toHaveBeenCalledWith(ID)
  expect(screen.getByText(/Serial 4/)).toBeTruthy()
  expect(screen.getByText("cough", { selector: "dd" })).toBeTruthy()
  expect(screen.getByRole("button", { name: "Save changes" })).toBeTruthy()
  expect(screen.getByRole("button", { name: "Move to this time" })).toBeTruthy()
  expect(
    screen.getByRole("button", { name: "Cancel appointment" })
  ).toBeTruthy()
  // The same day, in Bangladesh time, is asked for first.
  expect(api.listForProfessional).toHaveBeenCalledWith(
    "00000000-0000-4000-8000-000000000009",
    { date: "2099-01-15", perPage: 50 }
  )
})

it("offers no changes once the appointment is closed", async () => {
  api.getMine.mockResolvedValue(appointment({ status: "completed" }))

  await show()

  expect(screen.getByText("Completed")).toBeTruthy()
  expect(screen.queryByRole("button", { name: "Save changes" })).toBeNull()
  expect(api.listForProfessional).not.toHaveBeenCalled()
})

it("treats someone else's appointment as not found", async () => {
  api.getMine.mockRejectedValue(new ApiError(404))

  await expect(AppointmentDetail({ appointmentId: ID })).rejects.toThrow(
    "NEXT_NOT_FOUND"
  )
})

it("saves a new reason with the version it read", async () => {
  api.getMine.mockResolvedValue(appointment())
  api.updateMine.mockResolvedValue({ id: ID, version: 3, status: "confirmed" })

  await show()
  fireEvent.change(screen.getByLabelText("Reason for the visit"), {
    target: { value: "  dry cough " },
  })
  fireEvent.click(screen.getByRole("button", { name: "Save changes" }))

  await waitFor(() =>
    expect(api.updateMine).toHaveBeenCalledWith(ID, {
      version: 2,
      reason: "dry cough",
      visitType: "first",
    })
  )
  expect(await screen.findByText("Your changes are saved.")).toBeTruthy()
})

it("moves the appointment and opens the new one", async () => {
  api.getMine.mockResolvedValue(appointment())
  api.rescheduleMine.mockResolvedValue({
    id: NEW_ID,
    version: 1,
    status: "confirmed",
  })

  await show()
  fireEvent.click(screen.getByRole("radio"))
  fireEvent.click(screen.getByRole("button", { name: "Move to this time" }))

  await waitFor(() =>
    expect(api.rescheduleMine).toHaveBeenCalledWith(ID, {
      version: 2,
      slotId: SLOT,
    })
  )
  expect(router.push).toHaveBeenCalledWith(`/appointments/${NEW_ID}`)
})

it("asks before cancelling", async () => {
  api.getMine.mockResolvedValue(appointment())
  api.cancelMine.mockResolvedValue({ id: ID, version: 3, status: "cancelled" })

  await show()
  fireEvent.click(screen.getByRole("button", { name: "Cancel appointment" }))
  expect(api.cancelMine).not.toHaveBeenCalled()
  fireEvent.click(screen.getByRole("button", { name: "Yes, cancel" }))

  await waitFor(() =>
    expect(api.cancelMine).toHaveBeenCalledWith(ID, {
      reasonCode: "patient_request",
    })
  )
  expect(
    await screen.findByText("Your appointment has been cancelled.")
  ).toBeTruthy()
})
