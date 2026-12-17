import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { EmergencyContactList } from "@/features/emergency"

const api = vi.hoisted(() => ({
  listMembers: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: vi.fn(), push: vi.fn() }),
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    personalHealth: { family: { listMembers: api.listMembers } },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function contact(overrides: Record<string, unknown> = {}) {
  return {
    id: "member-1",
    version: 1,
    patientId: "patient",
    displayName: "Nana Roy",
    relationshipType: "parent",
    relationshipLabel: "Parent",
    phone: "+8801700000000",
    email: null,
    isEmergencyContact: true,
    isEmergencyPrimary: true,
    notes: null,
    revokedAt: null,
    createdAt: "2026-01-01T00:00:00Z",
    ...overrides,
  }
}

function page(data: unknown[]) {
  return { data, meta: { page: 1, perPage: 20, total: data.length } }
}

it("asks for the emergency contacts only", async () => {
  api.listMembers.mockResolvedValue(page([contact()]))

  render(await EmergencyContactList({ page: 1 }))

  expect(api.listMembers).toHaveBeenCalledWith({
    emergency: true,
    page: 1,
    perPage: 20,
  })
  expect(screen.getByText("Nana Roy")).toBeTruthy()
  expect(screen.getByText("First person to contact.")).toBeTruthy()
})

it("says there are no emergency contacts yet", async () => {
  api.listMembers.mockResolvedValue(page([]))

  render(await EmergencyContactList({ page: 1 }))

  expect(screen.getByText("No emergency contacts yet")).toBeTruthy()
})

it("reports a failed load", async () => {
  api.listMembers.mockRejectedValue(new Error("unavailable"))

  render(await EmergencyContactList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
})
