import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import {
  FamilyMemberList,
  FamilyMemberDetail,
  PatientDelegateList,
} from "@/features/family"

const api = vi.hoisted(() => ({
  listMembers: vi.fn(),
  listRelationships: vi.fn(),
  getMember: vi.fn(),
  participations: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: vi.fn(), push: vi.fn() }),
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    personalHealth: {
      family: {
        listMembers: api.listMembers,
        listRelationships: api.listRelationships,
        getMember: api.getMember,
      },
    },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function member(overrides: Record<string, unknown> = {}) {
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
    isEmergencyPrimary: false,
    notes: null,
    revokedAt: null,
    createdAt: "2026-01-01T00:00:00Z",
    ...overrides,
  }
}

function delegate(overrides: Record<string, unknown> = {}) {
  return {
    id: "delegate-1",
    version: 1,
    patientId: "patient",
    familyMemberId: "member-1",
    familyMemberName: "Nana Roy",
    delegateUserId: null,
    relationshipType: "guardian",
    validFrom: "2026-01-01T00:00:00Z",
    validUntil: null,
    revokedAt: null,
    createdAt: "2026-01-01T00:00:00Z",
    ...overrides,
  }
}

function page(data: unknown[]) {
  return { data, meta: { page: 1, perPage: 20, total: data.length } }
}

it("lists the patient's own family members", async () => {
  api.listMembers.mockResolvedValue(page([member()]))

  render(await FamilyMemberList({ page: 1 }))

  expect(api.listMembers).toHaveBeenCalledWith({ page: 1, perPage: 20 })
  expect(screen.getByText("Nana Roy")).toBeTruthy()
  expect(screen.getByText("Parent")).toBeTruthy()
  expect(screen.getByText("Emergency contact")).toBeTruthy()
})

it("says there are no family members yet", async () => {
  api.listMembers.mockResolvedValue(page([]))

  render(await FamilyMemberList({ page: 1 }))

  expect(screen.getByText("No family members yet")).toBeTruthy()
})

it("offers a way back to the first page when a later page is empty", async () => {
  api.listMembers.mockResolvedValue(page([]))

  render(await FamilyMemberList({ page: 4 }))

  expect(screen.getByText("Nothing on this page")).toBeTruthy()
})

it("reports a failed load", async () => {
  api.listMembers.mockRejectedValue(new Error("unavailable"))

  render(await FamilyMemberList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
})

it("lists who may act for the patient", async () => {
  api.listRelationships.mockResolvedValue(page([delegate()]))

  render(await PatientDelegateList({ page: 1 }))

  expect(screen.getByText("Nana Roy")).toBeTruthy()
  expect(screen.getByText(/guardian/)).toBeTruthy()
})

it("says nobody may act for the patient", async () => {
  api.listRelationships.mockResolvedValue(page([]))

  render(await PatientDelegateList({ page: 1 }))

  expect(screen.getByText("Nobody may act for you")).toBeTruthy()
})

it("shows one family member's saved details", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.getMember.mockResolvedValue(member())

  render(await FamilyMemberDetail({ memberId: "member-1" }))

  expect(api.getMember).toHaveBeenCalledWith("member-1")
  expect(screen.getAllByText("Nana Roy").length).toBeGreaterThan(0)
  expect(screen.getAllByText("+8801700000000").length).toBeGreaterThan(0)
  expect(
    screen.getByRole("button", { name: "Withdraw family member" })
  ).toBeTruthy()
})

it("does not show another patient's family member", async () => {
  api.participations.mockResolvedValue([
    { id: "other-patient", kind: "patient", status: "active" },
  ])
  api.getMember.mockResolvedValue(member())

  render(await FamilyMemberDetail({ memberId: "member-1" }))

  expect(screen.getByText("Family member not found")).toBeTruthy()
})
