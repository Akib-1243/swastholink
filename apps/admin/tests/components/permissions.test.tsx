import { ApiError } from "@swastholink/api-client"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  within,
} from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { PermissionList } from "@/features/security"

const api = vi.hoisted(() => ({
  auth: { confirmPassword: vi.fn() },
  governance: { permissions: vi.fn() },
}))
vi.mock("@/lib/api/client", () => ({ apiClient: { platform: api } }))

beforeEach(() => {
  vi.resetAllMocks()
  api.governance.permissions.mockResolvedValue({
    roles: [
      {
        id: "r1",
        code: "platform_admin",
        name: "Platform Administrator",
        scope: "platform",
        capabilities: ["role.manage"],
      },
      {
        id: "r2",
        code: "workspace_owner",
        name: "Workspace Owner",
        scope: "workspace",
        capabilities: ["workspace.read"],
      },
    ],
    permissions: [
      { id: "p1", code: "role.manage", description: "Delegate roles" },
      { id: "p2", code: "workspace.read", description: "Read workspace" },
      { id: "p3", code: "unused.code", description: "Unused" },
    ],
  })
})
afterEach(cleanup)

it("shows each permission with only the roles that include it", async () => {
  render(<PermissionList />)
  const row = async (text: string) =>
    within((await screen.findByText(text)).closest("li")!)

  expect(
    (await row("Delegate roles")).getByText("Platform Administrator")
  ).toBeTruthy()
  expect(
    (await row("Delegate roles")).queryByText("Workspace Owner")
  ).toBeNull()
  expect(
    (await row("Read workspace")).getByText("Workspace Owner")
  ).toBeTruthy()
  expect((await row("Unused")).getByText("No role")).toBeTruthy()
})

it("loads after the password is confirmed", async () => {
  api.governance.permissions.mockRejectedValueOnce(new ApiError(403))
  render(<PermissionList />)
  fireEvent.change(
    await screen.findByLabelText("Current password", { selector: "input" }),
    { target: { value: "synthetic-password" } }
  )
  fireEvent.click(screen.getByRole("button", { name: "Confirm password" }))
  await screen.findByText("Delegate roles")
})
