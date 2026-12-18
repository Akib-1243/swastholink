import { cleanup, screen } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { AccessCapabilities } from "@/features/access"
import { render } from "../render"

const api = vi.hoisted(() => ({
  platform: { identity: { capabilities: vi.fn() } },
}))
vi.mock("@/lib/api/client", () => ({ apiClient: api }))

beforeEach(() => {
  vi.resetAllMocks()
})
afterEach(cleanup)

it("lists platform and workspace capabilities from the server", async () => {
  api.platform.identity.capabilities.mockResolvedValue([
    { code: "admin.enter", scope: "platform" },
    { code: "patient.view", scope: "workspace", workspaceId: "workspace-1" },
  ])
  render(<AccessCapabilities />)

  expect(await screen.findByText("admin.enter")).toBeTruthy()
  expect(screen.getByText("patient.view")).toBeTruthy()
  expect(screen.getByText("Workspace workspace-1")).toBeTruthy()
  expect(screen.getByText("Platform permissions")).toBeTruthy()
  expect(screen.getByText("Workspace permissions")).toBeTruthy()
})

it("shows an empty state when no capability is assigned", async () => {
  api.platform.identity.capabilities.mockResolvedValue([])
  render(<AccessCapabilities />)

  await screen.findByText("No permissions are assigned to this account.")
})

it("offers a retry when capabilities cannot be loaded", async () => {
  api.platform.identity.capabilities.mockRejectedValueOnce(
    new Error("network down")
  )
  render(<AccessCapabilities />)

  await screen.findByText("Could not load the permissions for your account.")
})
