import { ApiError } from "@swastholink/api-client"
import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { AccountCta } from "@/components/marketing/account-cta"

const auth = vi.hoisted(() => ({ session: vi.fn(), logout: vi.fn() }))
vi.mock("@/lib/api/client", () => ({ apiClient: { platform: { auth } } }))

function renderCta() {
  const client = new QueryClient({
    defaultOptions: { queries: { retry: false } },
  })
  return render(
    <QueryClientProvider client={client}>
      <AccountCta />
    </QueryClientProvider>
  )
}

beforeEach(() => {
  auth.session.mockReset()
})
afterEach(cleanup)

it("asks a visitor to sign in or create an account", async () => {
  auth.session.mockRejectedValue(new ApiError(401))
  renderCta()
  expect(await screen.findByRole("link", { name: "Sign in" })).toBeTruthy()
  expect(screen.getByRole("link", { name: "Create an account" })).toBeTruthy()
})

it("sends a signed-in visitor to the portal instead of asking them to sign in", async () => {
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
  renderCta()
  expect(
    await screen.findByRole("link", { name: "Open my portal" })
  ).toBeTruthy()
  expect(screen.queryByRole("link", { name: "Sign in" })).toBeNull()
})
