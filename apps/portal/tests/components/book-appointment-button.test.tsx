import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { BookAppointmentButton } from "@/features/appointments"

const api = vi.hoisted(() => ({ book: vi.fn() }))
const router = vi.hoisted(() => ({ push: vi.fn() }))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => router,
}))
vi.mock("nextjs-toploader/app", () => ({
  useRouter: () => router,
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: { careDelivery: { slots: { book: api.book } } },
}))

const SLOT = {
  id: "00000000-0000-4000-8000-000000000003",
  professionalId: "00000000-0000-4000-8000-000000000009",
  startsAt: "2099-01-15T10:00:00Z",
  endsAt: "2099-01-15T10:15:00Z",
  available: 1,
}

const BOOKED_ID = "00000000-0000-4000-8000-000000000001"

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function show() {
  render(
    <QueryClientProvider client={new QueryClient()}>
      <BookAppointmentButton slot={SLOT} />
    </QueryClientProvider>
  )
}

it("tells the patient an automatically confirmed booking is confirmed", async () => {
  api.book.mockResolvedValue({
    id: BOOKED_ID,
    status: "confirmed",
    recordSharing: "not_requested",
  })

  show()
  fireEvent.click(screen.getByRole("button", { name: /Book/ }))

  await waitFor(() =>
    expect(screen.getByRole("status").textContent).toBe(
      "Your appointment is confirmed."
    )
  )
  expect(router.push).toHaveBeenCalledWith(`/appointments/${BOOKED_ID}`)
})

it("tells the patient an approval booking is a request the clinic must confirm", async () => {
  api.book.mockResolvedValue({
    id: BOOKED_ID,
    status: "requested",
    recordSharing: "not_requested",
  })

  show()
  fireEvent.click(screen.getByRole("button", { name: /Book/ }))

  await waitFor(() =>
    expect(screen.getByRole("status").textContent).toBe(
      "Your appointment request has been sent. The clinic still needs to confirm it."
    )
  )
  expect(screen.getByRole("status").textContent).not.toContain("is confirmed")
  expect(router.push).toHaveBeenCalledWith(`/appointments/${BOOKED_ID}`)
})

it("says the clinic can read the record only when the full share is in place", async () => {
  api.book.mockResolvedValue({
    id: BOOKED_ID,
    status: "confirmed",
    recordSharing: "granted",
  })

  show()
  fireEvent.click(screen.getByRole("checkbox"))
  fireEvent.click(screen.getByRole("button", { name: /Book/ }))

  await waitFor(() =>
    expect(screen.getByRole("status").textContent).toBe(
      "Your appointment is confirmed. The clinic can now read your health record."
    )
  )
  expect(api.book).toHaveBeenCalledWith(
    SLOT.id,
    expect.objectContaining({ shareRecord: true })
  )
})

it("says a narrower existing consent was left unchanged instead of claiming full access", async () => {
  api.book.mockResolvedValue({
    id: BOOKED_ID,
    status: "requested",
    recordSharing: "existing_limited",
  })

  show()
  fireEvent.click(screen.getByRole("checkbox"))
  fireEvent.click(screen.getByRole("button", { name: /Book/ }))

  await waitFor(() =>
    expect(screen.getByRole("status").textContent).toBe(
      "Your appointment request has been sent. The clinic still needs to confirm it. You already share a narrower set of records with this clinic, so that consent was left unchanged."
    )
  )
})
