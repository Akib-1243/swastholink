import { cleanup, fireEvent, screen, waitFor } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { InvitationList } from "@/features/invitations"
import { render } from "../render"

const api = vi.hoisted(() => ({
  platform: { memberships: { listReceived: vi.fn() } },
}))
vi.mock("@/lib/api/client", () => ({ apiClient: api }))

const invitation = {
  id: "invitation-1",
  workspaceId: "workspace-1",
  invitedBy: "Synthetic Admin",
  status: "open" as const,
  createdAt: "2026-12-15T07:00:00Z",
  expiresAt: "2026-12-22T07:00:00Z",
  acceptedAt: null,
  revokedAt: null,
}

beforeEach(() => {
  vi.resetAllMocks()
  api.platform.memberships.listReceived.mockResolvedValue({
    data: [invitation],
    meta: { page: 1, perPage: 20, total: 1 },
  })
})
afterEach(cleanup)

it("shows received invitations addressed to the signed-in account", async () => {
  render(<InvitationList />)

  expect(await screen.findByText("Workspace invitation")).toBeTruthy()
  expect(screen.getByText("Invited by Synthetic Admin")).toBeTruthy()
  expect(screen.getByText("workspace-1")).toBeTruthy()
  expect(screen.getByText("open")).toBeTruthy()
  expect(screen.getByText("2026-12-22 07:00 UTC")).toBeTruthy()
  expect(api.platform.memberships.listReceived).toHaveBeenCalledWith(1, 20)
})

it("shows an empty state when there are no invitations", async () => {
  api.platform.memberships.listReceived.mockResolvedValue({
    data: [],
    meta: { page: 1, perPage: 20, total: 0 },
  })
  render(<InvitationList />)

  await screen.findByText("You have no workspace invitations.")
})

it("pages through invitations", async () => {
  api.platform.memberships.listReceived
    .mockResolvedValueOnce({
      data: [invitation],
      meta: { page: 1, perPage: 20, total: 45 },
    })
    .mockResolvedValueOnce({
      data: [{ ...invitation, id: "invitation-2", status: "accepted" }],
      meta: { page: 2, perPage: 20, total: 45 },
    })
  render(<InvitationList />)

  await screen.findByText("open")
  fireEvent.click(screen.getByRole("button", { name: "Next" }))
  await waitFor(() =>
    expect(api.platform.memberships.listReceived).toHaveBeenCalledWith(2, 20)
  )
  await screen.findByText("accepted")
  expect(screen.getByText("Page 2 of 3")).toBeTruthy()
})

it("offers a retry when invitations cannot be loaded", async () => {
  api.platform.memberships.listReceived.mockRejectedValueOnce(
    new Error("network down")
  )
  render(<InvitationList />)

  await screen.findByText("Could not load your workspace invitations.")
})
