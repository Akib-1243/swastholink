import { ApiError } from "@swastholink/api-client"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { AuditEventList } from "@/features/security"
import { RoleManager, UserDirectory } from "@/features/users"

const api = vi.hoisted(() => ({
  auth: { confirmPassword: vi.fn() },
  governance: {
    accounts: vi.fn(),
    changeAccount: vi.fn(),
    changeRole: vi.fn(),
  },
  audit: { list: vi.fn() },
}))
vi.mock("@/lib/api/client", () => ({ apiClient: { platform: api } }))

const user = {
  id: "2",
  name: "Synthetic Two",
  email: "two@example.test",
  status: "active",
  emailVerified: true,
}
const meta = { page: 1, perPage: 20, total: 1 }

beforeEach(() => {
  vi.resetAllMocks()
  vi.spyOn(window, "confirm").mockReturnValue(true)
  api.governance.accounts.mockResolvedValue({ data: [user], meta })
})
afterEach(cleanup)

it("suspends an active account after confirmation and reloads", async () => {
  render(<UserDirectory actorId="1" />)
  fireEvent.click(
    await screen.findByRole("button", { name: "Suspend for review" })
  )
  await screen.findByText("Account updated.")
  expect(window.confirm).toHaveBeenCalledWith(
    "Confirm suspend for two@example.test?"
  )
  expect(api.governance.changeAccount).toHaveBeenCalledWith(
    "2",
    "suspend",
    "security_review"
  )
  expect(api.governance.accounts).toHaveBeenCalledTimes(2)
})

it("does nothing when the confirmation is cancelled", async () => {
  vi.mocked(window.confirm).mockReturnValue(false)
  render(<UserDirectory actorId="1" />)
  fireEvent.click(
    await screen.findByRole("button", { name: "Suspend for review" })
  )
  expect(api.governance.changeAccount).not.toHaveBeenCalled()
})

it("offers no action on your own account", async () => {
  render(<UserDirectory actorId="2" />)
  await screen.findByText("Synthetic Two")
  expect(
    screen.queryByRole("button", { name: "Suspend for review" })
  ).toBeNull()
})

it("grants the selected role", async () => {
  render(<RoleManager actorId="1" />)
  fireEvent.change(await screen.findByLabelText("Platform role"), {
    target: { value: "platform_reviewer" },
  })
  fireEvent.click(screen.getByRole("button", { name: "Apply" }))
  await waitFor(() =>
    expect(api.governance.changeRole).toHaveBeenCalledWith(
      "2",
      "grant",
      "platform_reviewer"
    )
  )
})

it("clears the rows when access is lost and reloads after the password", async () => {
  api.governance.changeAccount.mockRejectedValue(new ApiError(403))
  render(<UserDirectory actorId="1" />)
  fireEvent.click(
    await screen.findByRole("button", { name: "Suspend for review" })
  )
  fireEvent.change(
    await screen.findByLabelText("Current password", { selector: "input" }),
    { target: { value: "synthetic-password" } }
  )
  expect(screen.queryByText("Synthetic Two")).toBeNull()
  fireEvent.click(screen.getByRole("button", { name: "Confirm password" }))
  await screen.findByText("Synthetic Two")
  expect(api.auth.confirmPassword).toHaveBeenCalledWith("synthetic-password")
})

it("pages audit events on the server", async () => {
  api.audit.list.mockResolvedValue({
    data: [
      {
        id: "e1",
        action: "auth.login",
        outcome: "success",
        occurredAt: "2026-12-15T07:00:00Z",
      },
    ],
    meta: { ...meta, total: 30 },
  })
  render(<AuditEventList />)
  await screen.findByText("auth.login")
  fireEvent.click(screen.getByRole("button", { name: "Next" }))
  await waitFor(() => expect(api.audit.list).toHaveBeenLastCalledWith(2))
})
