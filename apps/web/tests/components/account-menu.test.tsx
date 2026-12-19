import { ApiError } from "@swastholink/api-client"
import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { cleanup, fireEvent, render, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { AccountMenu } from "@/components/navigation/account-menu"

const auth = vi.hoisted(() => ({ session: vi.fn(), logout: vi.fn() }))
vi.mock("@/lib/api/client", () => ({ apiClient: { platform: { auth } } }))

const account = {
  sessionId: "00000000-0000-4000-8000-000000000001",
  identity: {
    id: "1",
    name: "Test Person",
    email: "person@example.com",
    emailVerified: true,
    status: "active",
  },
  participations: [],
  memberships: [],
  capabilities: [],
  expiresAt: "2030-01-01T00:00:00Z",
}

function renderMenu() {
  const client = new QueryClient({
    defaultOptions: { queries: { retry: false }, mutations: { retry: false } },
  })
  return render(
    <QueryClientProvider client={client}>
      <AccountMenu />
    </QueryClientProvider>
  )
}

beforeEach(() => {
  auth.session.mockReset()
  auth.logout.mockReset()
})
afterEach(cleanup)

it("offers sign-in to a visitor Laravel does not recognise", async () => {
  auth.session.mockRejectedValue(new ApiError(401))
  renderMenu()
  expect(await screen.findByRole("link", { name: "Log in" })).toBeTruthy()
  expect(screen.queryByRole("button", { name: "Sign out" })).toBeNull()
})

it("shows the account link and signs out a signed-in visitor", async () => {
  auth.session.mockResolvedValue(account)
  auth.logout.mockResolvedValue({ status: "ok" })
  renderMenu()
  fireEvent.click(await screen.findByRole("button", { name: "Sign out" }))
  expect(await screen.findByRole("link", { name: "Log in" })).toBeTruthy()
  expect(auth.logout).toHaveBeenCalledOnce()
})

it("keeps the account controls when sign-out fails", async () => {
  auth.session.mockResolvedValue(account)
  auth.logout.mockRejectedValue(new ApiError(500))
  renderMenu()
  fireEvent.click(await screen.findByRole("button", { name: "Sign out" }))
  expect(await screen.findByRole("alert")).toBeTruthy()
  expect(screen.getByRole("link", { name: "My account" })).toBeTruthy()
})
