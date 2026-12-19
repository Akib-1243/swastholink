import { ApiError } from "@swastholink/api-client"
import { buildLoginRedirectUrl } from "@swastholink/auth"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { SignOutButton } from "@/components/shared/sign-out-button"
import { siteConfig } from "@/config/site"

const logout = vi.hoisted(() => vi.fn())
vi.mock("@/lib/api/client", () => ({
  apiClient: { platform: { auth: { logout } } },
}))

const assign = vi.fn()
const loginUrl = buildLoginRedirectUrl({ accountOrigin: siteConfig.accountUrl })

beforeEach(() => {
  logout.mockReset()
  assign.mockReset()
  vi.stubGlobal("location", { ...window.location, assign })
})
afterEach(() => {
  cleanup()
  vi.unstubAllGlobals()
})

it("ends the Laravel session and goes to the account sign-in page", async () => {
  logout.mockResolvedValue({ status: "ok" })
  render(<SignOutButton iconOnly />)
  fireEvent.click(screen.getByRole("button", { name: "Sign out" }))
  await waitFor(() => expect(assign).toHaveBeenCalledWith(loginUrl))
  expect(logout).toHaveBeenCalledOnce()
})

it("treats an already-ended session as signed out", async () => {
  logout.mockRejectedValue(new ApiError(401))
  render(<SignOutButton iconOnly />)
  fireEvent.click(screen.getByRole("button", { name: "Sign out" }))
  await waitFor(() => expect(assign).toHaveBeenCalledWith(loginUrl))
})

it("stays and says so when sign-out cannot be confirmed", async () => {
  logout.mockRejectedValue(new Error("network"))
  render(<SignOutButton iconOnly />)
  fireEvent.click(screen.getByRole("button", { name: "Sign out" }))
  expect(await screen.findByRole("alert")).toBeTruthy()
  expect(assign).not.toHaveBeenCalled()
})
