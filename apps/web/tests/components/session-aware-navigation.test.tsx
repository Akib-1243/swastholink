import { ApiError } from "@swastholink/api-client"
import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { cleanup, fireEvent, render, screen } from "@testing-library/react"
import type { ReactElement } from "react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { PublicSidebar } from "@/components/navigation/sidebar"
import { AccountCtaBand } from "@/features/marketing/components/account-cta-band"

const auth = vi.hoisted(() => ({ session: vi.fn(), logout: vi.fn() }))
vi.mock("@/lib/api/client", () => ({ apiClient: { platform: { auth } } }))
vi.mock("next/navigation", () => ({ usePathname: () => "/" }))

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

function renderWithQuery(ui: ReactElement) {
  const client = new QueryClient({
    defaultOptions: { queries: { retry: false }, mutations: { retry: false } },
  })
  return render(<QueryClientProvider client={client}>{ui}</QueryClientProvider>)
}

const band = {
  visitor: {
    title: "Start with a free account",
    description: "Visitor",
    primary: { label: "Create an account", href: "/register" },
  },
  signedIn: {
    title: "Welcome back",
    description: "Member",
    primary: { label: "Open my portal", href: "/portal/dashboard" },
  },
}

beforeEach(() => {
  auth.session.mockReset()
  auth.logout.mockReset()
})
afterEach(cleanup)

it("offers sign-in in the mobile menu to a visitor", async () => {
  auth.session.mockRejectedValue(new ApiError(401))
  renderWithQuery(<PublicSidebar />)
  fireEvent.click(screen.getByRole("button", { name: "Open navigation" }))
  expect(await screen.findByRole("link", { name: "Log in" })).toBeTruthy()
  expect(screen.queryByRole("button", { name: "Sign out" })).toBeNull()
})

it("offers the account and sign-out in the mobile menu once signed in", async () => {
  auth.session.mockResolvedValue(account)
  auth.logout.mockResolvedValue({ status: "ok" })
  renderWithQuery(<PublicSidebar />)
  fireEvent.click(screen.getByRole("button", { name: "Open navigation" }))
  fireEvent.click(await screen.findByRole("button", { name: "Sign out" }))
  expect(await screen.findByRole("link", { name: "Log in" })).toBeTruthy()
  expect(auth.logout).toHaveBeenCalledOnce()
})

it("invites a visitor to create an account", async () => {
  auth.session.mockRejectedValue(new ApiError(401))
  renderWithQuery(<AccountCtaBand {...band} />)
  await vi.waitFor(() => expect(auth.session).toHaveBeenCalled())
  expect(screen.getByRole("link", { name: "Create an account" })).toBeTruthy()
})

it("points a signed-in visitor to the portal instead of sign-up", async () => {
  auth.session.mockResolvedValue(account)
  renderWithQuery(<AccountCtaBand {...band} />)
  expect(await screen.findByText("Welcome back")).toBeTruthy()
  expect(screen.getByRole("link", { name: "Open my portal" })).toBeTruthy()
  expect(screen.queryByRole("link", { name: "Create an account" })).toBeNull()
})
