import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { PatientVisitDetails } from "@/features/health-records"

const api = vi.hoisted(() => ({
  encounter: vi.fn(),
  notes: vi.fn(),
  participations: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    clinical: {
      encounters: { getById: api.encounter },
      notes: { list: api.notes },
    },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

const encounter = {
  id: "encounter-synthetic",
  appointmentId: "appointment-synthetic",
  encounterType: "outpatient",
  facilityId: null,
  status: "completed",
  endedAt: "2026-03-10T09:30:00Z",
  record: {
    id: "record-encounter",
    patientId: "patient-synthetic",
    recordKind: "encounter",
    status: "final",
    sourceKind: "clinician",
    source: null,
    eventAt: "2026-03-10T09:00:00Z",
    recordedAt: "2026-03-10T09:00:00Z",
    workspace: { id: "workspace-synthetic", name: "Synthetic Clinic" },
    author: { name: "Synthetic Clinician" },
    version: 1,
    hasContent: true,
    amendments: [],
  },
}

it("shows the patient's exact visit and linked note", async () => {
  api.participations.mockResolvedValue([
    { id: "patient-synthetic", kind: "patient", status: "active" },
  ])
  api.encounter.mockResolvedValue(encounter)
  api.notes.mockResolvedValue({
    data: [
      {
        id: "note-synthetic",
        encounterId: "encounter-synthetic",
        body: "Synthetic visit note",
        record: { ...encounter.record, recordKind: "clinical_note" },
      },
    ],
    meta: { page: 1, perPage: 100, total: 1 },
  })

  render(await PatientVisitDetails({ encounterId: "encounter-synthetic" }))

  expect(api.encounter).toHaveBeenCalledWith("encounter-synthetic")
  expect(api.notes).toHaveBeenCalledWith({
    patientId: "patient-synthetic",
    encounterId: "encounter-synthetic",
    page: 1,
    perPage: 100,
  })
  expect(screen.getByText("Visit note")).toBeTruthy()
  expect(screen.getByText("Synthetic visit note")).toBeTruthy()
  expect(screen.getByText("Completed")).toBeTruthy()
})

it("does not display another patient's visit", async () => {
  api.participations.mockResolvedValue([
    { id: "patient-synthetic", kind: "patient", status: "active" },
  ])
  api.encounter.mockResolvedValue({
    ...encounter,
    record: { ...encounter.record, patientId: "another-patient" },
  })
  api.notes.mockResolvedValue({
    data: [],
    meta: { page: 1, perPage: 100, total: 0 },
  })

  render(await PatientVisitDetails({ encounterId: "encounter-synthetic" }))

  expect(screen.getByText("Visit not found")).toBeTruthy()
})
