import { cleanup, waitFor } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { LoginForm } from "@/features/authentication"
import { render } from "../render"

const navigation = vi.hoisted(() => ({ search: new URLSearchParams() }))
vi.mock("next/navigation", () => ({
  useSearchParams: () => navigation.search,
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: { platform: { auth: { login: vi.fn() } } },
}))

const replace = vi.fn()

beforeEach(() => {
  replace.mockReset()
  navigation.search = new URLSearchParams()
  vi.stubGlobal("location", { ...window.location, hash: "", replace })
})
afterEach(() => {
  cleanup()
  vi.unstubAllGlobals()
})

it("sends a signed-in visitor on to the page they asked for", async () => {
  navigation.search = new URLSearchParams({ returnTo: "/account/sessions" })
  render(<LoginForm signedIn />)
  await waitFor(() => expect(replace).toHaveBeenCalledWith("/account/sessions"))
})

it("never sends a signed-in visitor to another site", async () => {
  navigation.search = new URLSearchParams({ returnTo: "https://evil.test/" })
  render(<LoginForm signedIn />)
  await waitFor(() => expect(replace).toHaveBeenCalledWith("/account/overview"))
})

it("shows the form to a visitor who is not signed in", () => {
  const view = render(<LoginForm />)
  expect(view.getByRole("button", { name: "Sign in" })).toBeTruthy()
  expect(replace).not.toHaveBeenCalled()
})
