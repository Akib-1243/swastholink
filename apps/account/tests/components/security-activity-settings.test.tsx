import { cleanup, fireEvent, screen, waitFor } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { SecurityActivitySettings } from "@/features/sessions"
import { render } from "../render"

const api = vi.hoisted(() => ({
  auth: { securityActivity: vi.fn(), loginHistory: vi.fn() },
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: { platform: api },
}))

const event = {
  id: "event-1",
  action: "auth.login",
  outcome: "success",
  occurredAt: "2026-12-18T10:00:00Z",
  reasonCode: null,
}

beforeEach(() => {
  vi.resetAllMocks()
  api.auth.securityActivity.mockImplementation((page: number) =>
    Promise.resolve({
      data: [{ ...event, id: `event-${page}` }],
      meta: { page, perPage: 20, total: 45 },
    })
  )
  api.auth.loginHistory.mockResolvedValue({
    data: [
      {
        id: "login-1",
        action: "auth.login.failed",
        outcome: "denied",
        occurredAt: "2026-12-18T09:00:00Z",
        reasonCode: "bad_credentials",
      },
    ],
    meta: { page: 1, perPage: 20, total: 1 },
  })
})
afterEach(cleanup)

it("shows security events and sign-in history", async () => {
  render(<SecurityActivitySettings />)

  expect(await screen.findByText("auth.login")).toBeTruthy()
  expect(screen.getByText("auth.login.failed")).toBeTruthy()
  expect(screen.getByText("Reason: bad_credentials")).toBeTruthy()
  expect(screen.getByText("2026-12-18 10:00 UTC")).toBeTruthy()
  expect(api.auth.securityActivity).toHaveBeenCalledWith(1, 20)
  expect(api.auth.loginHistory).toHaveBeenCalledWith(1, 20)
})

it("pages through security events", async () => {
  render(<SecurityActivitySettings />)

  await screen.findByText("Page 1 of 3")
  fireEvent.click(screen.getByRole("button", { name: "Next" }))
  await waitFor(() =>
    expect(api.auth.securityActivity).toHaveBeenCalledWith(2, 20)
  )
  await screen.findByText("Page 2 of 3")
})

it("shows an empty state when no activity is recorded", async () => {
  api.auth.securityActivity.mockResolvedValue({
    data: [],
    meta: { page: 1, perPage: 20, total: 0 },
  })
  api.auth.loginHistory.mockResolvedValue({
    data: [],
    meta: { page: 1, perPage: 20, total: 0 },
  })
  render(<SecurityActivitySettings />)

  await screen.findByText("No recent security events recorded.")
  expect(screen.getByText("No sign-in history recorded.")).toBeTruthy()
})
