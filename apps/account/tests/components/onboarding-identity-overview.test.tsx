import { cleanup, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { OnboardingIdentityOverview } from "@/features/onboarding"
import { render } from "../render"

const api = vi.hoisted(() => ({
  platform: { identity: { me: vi.fn() } },
}))
vi.mock("@/lib/api/client", () => ({ apiClient: api }))

beforeEach(() => {
  vi.resetAllMocks()
  api.platform.identity.me.mockResolvedValue({
    id: "account-1",
    name: "Synthetic Person",
    email: "person@example.test",
    emailVerified: true,
    status: "active",
  })
})
afterEach(cleanup)

it("shows the canonical identity before choosing a participation", async () => {
  render(<OnboardingIdentityOverview />)

  expect(await screen.findByText("Synthetic Person")).toBeTruthy()
  expect(screen.getByText("person@example.test")).toBeTruthy()
  expect(screen.getByText("Verified")).toBeTruthy()
  expect(
    screen.getByRole("link", { name: "Choose a participation" })
  ).toBeTruthy()
})
