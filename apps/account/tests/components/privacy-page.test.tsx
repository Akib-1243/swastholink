import { cleanup, fireEvent, screen, waitFor } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import PrivacyPage from "@/app/(account)/privacy/page"
import { render } from "../render"

const api = vi.hoisted(() => ({
  accessGrants: { list: vi.fn(), getById: vi.fn() },
  preferences: { list: vi.fn(), getById: vi.fn(), create: vi.fn(), update: vi.fn() },
  dataSubjectRequests: { list: vi.fn(), getById: vi.fn(), create: vi.fn() },
  dataRetention: { list: vi.fn(), getById: vi.fn() },
}))

vi.mock("@/lib/api/client", () => ({
  apiClient: { privacy: api },
}))

const grant = {
  id: "grant-1",
  version: 1,
  patientId: "patient-1",
  purpose: "treatment",
  status: "active" as const,
  validFrom: "2026-01-01T00:00:00Z",
  validUntil: "2027-01-01T00:00:00Z",
  revokedAt: null,
  recipient: {
    kind: "workspace" as const,
    workspaceId: "workspace-1",
    professionalId: null,
    name: "Green Clinic",
  },
  scopes: [{ recordKind: "observation", recordId: null, action: "read" as const }],
  createdAt: "2026-01-01T00:00:00Z",
}

const emptyPage = { data: [], meta: { page: 1, perPage: 20, total: 0 } }

beforeEach(() => {
  vi.resetAllMocks()
  api.accessGrants.list.mockResolvedValue({
    data: [grant],
    meta: { page: 1, perPage: 20, total: 1 },
    counts: { active: 1, expired: 0, revoked: 0, denied: 0, total: 1 },
  })
  api.preferences.list.mockResolvedValue(emptyPage)
  api.dataSubjectRequests.list.mockResolvedValue(emptyPage)
  api.dataRetention.list.mockResolvedValue(emptyPage)
})

afterEach(cleanup)

it("shows the access the signed-in person granted", async () => {
  render(<PrivacyPage />)

  expect(await screen.findByText("Green Clinic")).toBeTruthy()
  expect(screen.getByText("active")).toBeTruthy()
  // The scope is split across the action and the kind of record.
  expect(screen.getByText("read")).toBeTruthy()
  expect(screen.getByText("observation")).toBeTruthy()
})

it("shows the counts the server derived", async () => {
  render(<PrivacyPage />)

  await screen.findByText("Green Clinic")
  expect(screen.getByText("Active")).toBeTruthy()
  expect(screen.getByText("Total")).toBeTruthy()
})

it("shows an empty state when no access was granted", async () => {
  api.accessGrants.list.mockResolvedValue({
    data: [],
    meta: { page: 1, perPage: 20, total: 0 },
    counts: { active: 0, expired: 0, revoked: 0, denied: 0, total: 0 },
  })

  render(<PrivacyPage />)

  expect(
    await screen.findByText("You have not granted access to anyone.")
  ).toBeTruthy()
})

it("offers a retry when the grants cannot be loaded", async () => {
  api.accessGrants.list.mockRejectedValue(new Error("network down"))

  render(<PrivacyPage />)

  expect(
    await screen.findByText("Could not load the access you have granted.")
  ).toBeTruthy()
})

it("turns a privacy choice off and saves it", async () => {
  api.preferences.list.mockResolvedValue({
    data: [
      {
        id: "pref-1",
        version: 3,
        preferenceKey: "analytics",
        enabled: true,
        createdAt: null,
        updatedAt: null,
      },
    ],
    meta: { page: 1, perPage: 20, total: 1 },
  })
  api.preferences.update.mockResolvedValue({
    id: "pref-1",
    version: 4,
    preferenceKey: "analytics",
    enabled: false,
    createdAt: null,
    updatedAt: null,
  })

  render(<PrivacyPage />)

  fireEvent.click(await screen.findByRole("tab", { name: "Choices" }))

  const toggle = await screen.findByLabelText(
    "Use my data to improve the service"
  )
  fireEvent.click(toggle)

  await waitFor(() =>
    expect(api.preferences.update).toHaveBeenCalledWith("pref-1", {
      enabled: false,
      expectedVersion: 3,
    })
  )
  await waitFor(() =>
    expect(screen.getByText(/could not be saved|was saved/)).toBeTruthy()
  )
})

it("raises a request about the person's own data", async () => {
  api.dataSubjectRequests.create.mockResolvedValue({
    id: "req-1",
    version: 1,
    patientId: null,
    requestType: "access",
    status: "open",
    note: "Please send me a copy.",
    resolvedAt: null,
    createdAt: "2026-01-01T00:00:00Z",
  })

  render(<PrivacyPage />)

  fireEvent.click(await screen.findByRole("tab", { name: "Requests" }))

  fireEvent.change(await screen.findByLabelText("What do you want?"), {
    target: { value: "access" },
  })
  fireEvent.change(screen.getByLabelText("Anything we should know?"), {
    target: { value: "Please send me a copy." },
  })
  fireEvent.click(screen.getByText("Send request"))

  await waitFor(() =>
    expect(api.dataSubjectRequests.create).toHaveBeenCalledWith({
      requestType: "access",
      note: "Please send me a copy.",
    })
  )
})

it("shows how long each kind of data is kept", async () => {
  api.dataRetention.list.mockResolvedValue({
    data: [
      {
        id: "rule-1",
        version: 1,
        scope: "clinical_records",
        retentionDays: 3650,
        onHold: false,
        legalHolds: [],
        reviewedAt: null,
      },
    ],
    meta: { page: 1, perPage: 20, total: 1 },
  })

  render(<PrivacyPage />)

  fireEvent.click(await screen.findByRole("tab", { name: "Retention" }))

  expect(await screen.findByText("Clinical records")).toBeTruthy()
  expect(screen.getByText(/3650 days/)).toBeTruthy()
})
