import { ApiError } from "@swastholink/api-client"
import { cleanup, fireEvent, screen, waitFor } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { ConfirmLinkCard } from "@/features/identity/components/confirm-link-card"
import { InviteMemberForm } from "@/features/memberships/components/invite-member-form"
import { ChangeEmailForm } from "@/features/profile/components/change-email-form"
import { SessionSettings } from "@/features/sessions/components/session-settings"
import { render } from "../render"

const api = vi.hoisted(() => ({
  auth: {
    confirmPassword: vi.fn(),
    sessions: vi.fn(),
    securityActivity: vi.fn(),
    revokeSession: vi.fn(),
  },
  governance: {
    invite: vi.fn(),
    changeEmail: vi.fn(),
    acceptInvitation: vi.fn(),
    confirmEmail: vi.fn(),
  },
}))
vi.mock("@/lib/api/client", () => ({ apiClient: { platform: api } }))

beforeEach(() => {
  vi.resetAllMocks()
  window.history.replaceState(null, "", "/account/overview")
})
afterEach(cleanup)

function fill(label: RegExp, value: string) {
  fireEvent.change(screen.getByLabelText(label, { selector: "input" }), {
    target: { value },
  })
}
function press(name: string) {
  fireEvent.click(screen.getByRole("button", { name }))
}

it("confirms the password before inviting a member", async () => {
  render(<InviteMemberForm workspaceId="workspace-1" />)
  fill(/Invite by email/, "member@example.test")
  fill(/Current password/, "synthetic")
  press("Send invitation")
  await screen.findByText(/Invitation sent/)
  expect(api.auth.confirmPassword).toHaveBeenCalledWith("synthetic")
  expect(api.governance.invite).toHaveBeenCalledWith(
    "workspace-1",
    "member@example.test"
  )
})

it("does not request an email change when the password is wrong", async () => {
  api.auth.confirmPassword.mockRejectedValue(new Error("wrong"))
  render(<ChangeEmailForm />)
  fill(/New email address/, "new@example.test")
  fill(/Current password/, "wrong")
  press("Verify new address")
  await screen.findByText(/Could not send the link/)
  expect(api.governance.changeEmail).not.toHaveBeenCalled()
})

it("accepts an invitation link without a password", async () => {
  window.history.replaceState(null, "", "#invitation=token-1")
  render(<ConfirmLinkCard />)
  press("Confirm")
  await screen.findByText(/Invitation accepted/)
  expect(api.governance.acceptInvitation).toHaveBeenCalledWith("token-1")
  expect(api.auth.confirmPassword).not.toHaveBeenCalled()
  expect(window.location.hash).toBe("")
})

it("confirms the password before changing the email from a link", async () => {
  window.history.replaceState(null, "", "#email=token-2")
  render(<ConfirmLinkCard />)
  fill(/Current password/, "synthetic")
  press("Confirm")
  await screen.findByText(/Email updated/)
  expect(api.auth.confirmPassword).toHaveBeenCalledWith("synthetic")
  expect(api.governance.confirmEmail).toHaveBeenCalledWith("token-2")
})

it("asks for the password when revoking a session needs it", async () => {
  api.auth.sessions.mockResolvedValue([
    {
      revocationHandle: "handle-1",
      deviceLabel: "Other browser",
      lastActiveAt: "2026-12-15T07:00:00Z",
      isCurrent: false,
    },
  ])
  api.auth.securityActivity.mockResolvedValue({ data: [] })
  api.auth.revokeSession.mockRejectedValueOnce(
    Object.assign(Object.create(ApiError.prototype), { status: 403 })
  )
  render(<SessionSettings />)
  await screen.findByText("Other browser")
  press("Revoke")
  await screen.findByText("Confirm your password")
  fill(/Current password/, "synthetic")
  press("Confirm password")
  await screen.findByText(/Identity confirmed/)
  expect(api.auth.confirmPassword).toHaveBeenCalledWith("synthetic")
  await waitFor(() =>
    expect(screen.queryByText("Confirm your password")).toBeNull()
  )
})
