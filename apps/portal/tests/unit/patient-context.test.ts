import { beforeEach, expect, it, vi } from "vitest"
import { getOwnPatientId } from "@/lib/clinical/patient-context"

const participations = vi.hoisted(() => vi.fn())
vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations } },
  }),
}))

beforeEach(() => participations.mockReset())

it("picks the active patient profile, not another role of the account", async () => {
  participations.mockResolvedValue([
    { id: "doctor", kind: "professional", status: "active" },
    { id: "patient", kind: "patient", status: "active" },
  ])
  expect(await getOwnPatientId()).toBe("patient")
})

it("finds nothing when the patient profile is not active", async () => {
  participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "suspended" },
  ])
  expect(await getOwnPatientId()).toBeNull()
})
