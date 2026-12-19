import { ApiError } from "@swastholink/api-client"
import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { AccountActions } from "@/components/marketing/account-actions"

const auth = vi.hoisted(() => ({ session: vi.fn(), logout: vi.fn() }))
vi.mock("@/lib/api/client", () => ({ apiClient: { platform: { auth } } }))

function renderActions() {
  const client = new QueryClient({
    defaultOptions: { queries: { retry: false } },
  })
  return render(
    <QueryClientProvider client={client}>
      <AccountActions size="lg" registerFirst />
    </QueryClientProvider>
  )
}

beforeEach(() => {
  auth.session.mockReset()
})
afterEach(cleanup)

it("leads with account creation for a visitor, as the home page hero does", async () => {
  auth.session.mockRejectedValue(new ApiError(401))
  renderActions()
  await vi.waitFor(() => expect(auth.session).toHaveBeenCalled())
  const links = screen.getAllByRole("link").map((link) => link.textContent)
  expect(links).toEqual(["Create an account", "Sign in"])
})

it("offers the portal and account to a signed-in visitor", async () => {
  auth.session.mockResolvedValue({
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
  })
  renderActions()
  expect(
    await screen.findByRole("link", { name: "Open my portal" })
  ).toBeTruthy()
  expect(screen.getByRole("link", { name: "My account" })).toBeTruthy()
  expect(screen.queryByRole("link", { name: "Create an account" })).toBeNull()
})
