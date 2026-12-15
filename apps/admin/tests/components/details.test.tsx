import { ApiError } from "@swastholink/api-client"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { OrganizationDetails } from "@/features/organizations"
import { UserDetails } from "@/features/users"

const api = vi.hoisted(() => ({
  auth: { confirmPassword: vi.fn() },
  governance: {
    organization: vi.fn(),
    changeOrganization: vi.fn(),
    changeWorkspace: vi.fn(),
    person: vi.fn(),
    accountRoles: vi.fn(),
    changeAccount: vi.fn(),
    changeRole: vi.fn(),
    reconcilePerson: vi.fn(),
  },
}))
vi.mock("@/lib/api/client", () => ({ apiClient: { platform: api } }))

const organization = {
  id: "org-1",
  name: "Synthetic Clinic",
  slug: "synthetic-clinic",
  status: "active",
  organizationType: "clinic",
  verificationStatus: "approved",
  workspaceCount: 1,
  createdAt: "2026-12-15T07:00:00Z",
  workspaces: [{ id: "ws-1", name: "Main branch", status: "active" }],
}
const account = {
  name: "Synthetic Two",
  emailVerified: true,
  status: "active",
  createdAt: "2026-12-15T07:00:00Z",
}
const user = {
  ...account,
  id: "2",
  email: "two@example.test",
  participations: ["patient"],
  possibleDuplicates: [{ ...account, id: "3", email: "three@example.test" }],
}

const renderUser = (actorId = "1", canManageRoles = true) =>
  render(
    <UserDetails userId="2" actorId={actorId} canManageRoles={canManageRoles}>
      <p>Activity section</p>
    </UserDetails>
  )

beforeEach(() => {
  vi.resetAllMocks()
  vi.spyOn(window, "confirm").mockReturnValue(true)
  api.governance.organization.mockResolvedValue(organization)
  api.governance.person.mockResolvedValue(user)
  api.governance.accountRoles.mockResolvedValue({
    data: [
      {
        roleCode: "workspace_owner",
        roleName: "Workspace Owner",
        scope: "workspace",
        workspaceId: "ws-1",
        workspaceName: "Main branch",
      },
    ],
  })
})
afterEach(cleanup)

it("suspends an organization and one of its workspaces", async () => {
  render(<OrganizationDetails organizationId="org-1" />)
  fireEvent.click(
    await screen.findByRole("button", {
      name: "Suspend organization Synthetic Clinic",
    })
  )
  await screen.findByText("Organization updated.")
  expect(api.governance.changeOrganization).toHaveBeenCalledWith(
    "org-1",
    "suspend",
    "security_review"
  )
  fireEvent.click(
    screen.getByRole("button", { name: "Suspend workspace Main branch" })
  )
  await screen.findByText("Workspace updated.")
  expect(api.governance.changeWorkspace).toHaveBeenCalledWith(
    "ws-1",
    "suspend",
    "security_review"
  )
  expect(api.governance.organization).toHaveBeenCalledTimes(3)
})

it("offers no workspace action while the organization is suspended", async () => {
  api.governance.organization.mockResolvedValue({
    ...organization,
    status: "suspended",
  })
  render(<OrganizationDetails organizationId="org-1" />)
  await screen.findByRole("button", {
    name: "Restore organization Synthetic Clinic",
  })
  expect(screen.queryByRole("button", { name: /workspace/ })).toBeNull()
})

it("does nothing when the confirmation is cancelled", async () => {
  vi.mocked(window.confirm).mockReturnValue(false)
  render(<OrganizationDetails organizationId="org-1" />)
  fireEvent.click(
    await screen.findByRole("button", {
      name: "Suspend organization Synthetic Clinic",
    })
  )
  expect(api.governance.changeOrganization).not.toHaveBeenCalled()
})

it("says when the record does not exist, without asking for a password", async () => {
  api.governance.organization.mockRejectedValue(new ApiError(404))
  render(<OrganizationDetails organizationId="missing" />)
  await screen.findByText("This record was not found.")
  expect(screen.queryByLabelText("Current password")).toBeNull()
  expect(screen.queryByRole("button", { name: "Try again" })).toBeNull()
})

it("loads again after a failed request", async () => {
  api.governance.organization.mockRejectedValueOnce(new ApiError(500))
  render(<OrganizationDetails organizationId="org-1" />)
  fireEvent.click(await screen.findByRole("button", { name: "Try again" }))
  await screen.findByText("Synthetic Clinic")
  expect(screen.queryByRole("button", { name: "Try again" })).toBeNull()
})

it("shows the account only after the password is confirmed", async () => {
  api.governance.person.mockRejectedValueOnce(new ApiError(403))
  renderUser()
  fireEvent.change(
    await screen.findByLabelText("Current password", { selector: "input" }),
    { target: { value: "synthetic-password" } }
  )
  expect(screen.queryByText("Activity section")).toBeNull()
  fireEvent.click(screen.getByRole("button", { name: "Confirm password" }))
  await screen.findByText("Activity section")
  expect(api.auth.confirmPassword).toHaveBeenCalledWith("synthetic-password")
})

it("suspends the account, changes a role and closes a duplicate", async () => {
  renderUser()
  fireEvent.click(
    await screen.findByRole("button", { name: "Suspend for review" })
  )
  await screen.findByText("Account updated.")
  expect(api.governance.changeAccount).toHaveBeenCalledWith(
    "2",
    "suspend",
    "security_review"
  )

  await screen.findByText("Workspace: Main branch")
  fireEvent.click(screen.getByRole("button", { name: "Apply" }))
  await screen.findByText("Roles updated.")
  expect(api.governance.changeRole).toHaveBeenCalledWith(
    "2",
    "grant",
    "audit_reader"
  )

  fireEvent.click(screen.getByRole("button", { name: "Close duplicate" }))
  await waitFor(() =>
    expect(api.governance.reconcilePerson).toHaveBeenCalledWith("2", "3")
  )
})

it("offers no change on your own account and hides roles without permission", async () => {
  renderUser("2", false)
  await screen.findByText("Activity section")
  expect(
    screen.queryByRole("button", { name: "Suspend for review" })
  ).toBeNull()
  expect(api.governance.accountRoles).not.toHaveBeenCalled()
})
