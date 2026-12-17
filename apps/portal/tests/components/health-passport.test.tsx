import { cleanup, render, screen } from "@testing-library/react"
import { ApiError } from "@swastholink/api-client"
import { afterEach, expect, it, vi } from "vitest"
import { HealthPassportView } from "@/features/health-passport"

const api = vi.hoisted(() => ({
  get: vi.fn(),
  participations: vi.fn(),
  generate: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: vi.fn(), push: vi.fn() }),
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    personalHealth: { passport: { get: api.get, generate: api.generate } },
  }),
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: {
    personalHealth: { passport: { generate: api.generate } },
  },
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

const empty = { complete: true, total: 0, items: [] }

function passport(overrides: Record<string, unknown> = {}) {
  return {
    patient: {
      id: "patient",
      displayName: "Pat Patient",
      birthDate: "1990-01-01",
      administrativeGender: "female",
      access: "self",
      version: 1,
    },
    generatedAt: "2026-03-04T09:00:00Z",
    outdated: false,
    sections: {
      allergies: empty,
      diagnoses: empty,
      observations: empty,
      encounters: empty,
      reports: empty,
    },
    ...overrides,
  }
}

it("shows a missing passport apart from a failed request", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.get.mockRejectedValue(new ApiError({ status: 404 }))

  render(await HealthPassportView({ patientId: "patient" }))

  expect(api.get).toHaveBeenCalledWith("patient")
  expect(screen.getByText("You have no health passport yet")).toBeTruthy()
})

it("shows the sections of an existing passport", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.get.mockResolvedValue(
    passport({
      sections: {
        allergies: empty,
        diagnoses: {
          complete: true,
          total: 1,
          items: [
            {
              record: {
                id: "record-1",
                patientId: "patient",
                recordKind: "diagnosis",
                status: "final",
                sourceKind: "clinician",
                source: null,
                eventAt: "2026-03-04T09:00:00Z",
                recordedAt: "2026-03-04T09:00:00Z",
                workspace: { id: "workspace-1", name: "City Clinic" },
                author: null,
                version: 1,
                hasContent: true,
              },
              content: {
                id: "content-1",
                encounterId: null,
                codingSystem: null,
                code: null,
                display: "Type 2 diabetes",
                clinicalStatus: "active",
              },
            },
          ],
        },
        observations: empty,
        encounters: empty,
        reports: empty,
      },
    })
  )

  render(await HealthPassportView({ patientId: "patient" }))

  expect(screen.getByText("Diagnoses")).toBeTruthy()
  expect(screen.getByText("Type 2 diabetes")).toBeTruthy()
  expect(screen.getByText(/matches your records today/)).toBeTruthy()
})

it("does not claim an incomplete section is empty", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.get.mockResolvedValue(
    passport({
      sections: {
        allergies: { complete: false, total: 0, items: [] },
        diagnoses: empty,
        observations: empty,
        encounters: empty,
        reports: empty,
      },
    })
  )

  render(await HealthPassportView({ patientId: "patient" }))

  expect(screen.getByText("Not fully shared")).toBeTruthy()
  expect(
    screen.getByText("Some records are not shared with you")
  ).toBeTruthy()
})

it("does not read the passport without an active patient profile", async () => {
  api.get.mockRejectedValue(Object.assign(new Error("nope"), { status: 500 }))

  render(await HealthPassportView({ patientId: null }))

  expect(api.get).not.toHaveBeenCalled()
  expect(screen.getByRole("alert")).toBeTruthy()
})
