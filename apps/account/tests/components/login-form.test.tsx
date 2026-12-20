import { cleanup, fireEvent, waitFor } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { LoginForm } from "@/features/authentication"
import { render } from "../render"

const navigation = vi.hoisted(() => ({ search: new URLSearchParams() }))
const api = vi.hoisted(() => ({ login: vi.fn() }))
vi.mock("next/navigation", () => ({
  useSearchParams: () => navigation.search,
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: { platform: { auth: api } },
}))

const replace = vi.fn()
const assign = vi.fn()

beforeEach(() => {
  replace.mockReset()
  assign.mockReset()
  api.login.mockReset()
  navigation.search = new URLSearchParams()
  vi.stubGlobal("location", { ...window.location, hash: "", replace, assign })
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

it("sends a login that needs a second step to the code page with the return path", async () => {
  navigation.search = new URLSearchParams({ returnTo: "/portal/appointments" })
  api.login.mockResolvedValue({
    status: "mfa_required",
    methods: ["totp"],
    expiresAt: "2099-01-01T00:00:00Z",
  })
  const view = render(<LoginForm />)
  fireEvent.change(view.getByLabelText(/^Email address$/), {
    target: { value: "mfa@example.test" },
  })
  fireEvent.change(view.getByLabelText(/^Password$/), {
    target: { value: "MfaPass12345!" },
  })
  fireEvent.click(view.getByRole("button", { name: "Sign in" }))

  await waitFor(() =>
    expect(assign).toHaveBeenCalledWith(
      "/account/mfa?returnTo=%2Fportal%2Fappointments"
    )
  )
  expect(replace).not.toHaveBeenCalled()
})
