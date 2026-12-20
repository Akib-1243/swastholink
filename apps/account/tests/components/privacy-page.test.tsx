import { cleanup, fireEvent, screen, waitFor } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import PrivacyPage from "@/app/(account)/privacy/page"
import { render } from "../render"

const api = vi.hoisted(() => ({
  accessGrants: { list: vi.fn(), getById: vi.fn() },
  preferences: {
    list: vi.fn(),
    getById: vi.fn(),
    create: vi.fn(),
    update: vi.fn(),
  },
  dataRequests: { list: vi.fn(), getById: vi.fn(), create: vi.fn() },
  retention: { list: vi.fn(), getById: vi.fn() },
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
  scopes: [
    { recordKind: "observation", recordId: null, action: "read" as const },
  ],
  createdAt: "2026-01-01T00:00:00Z",
}

const emptyPage = { data: [], meta: { page: 1, perPage: 20, total: 0 } }

beforeEach(() => {
  vi.resetAllMocks()
  api.accessGrants.list.mockResolvedValue({
    data: [grant],
    meta: { page: 1, perPage: 20, total: 1 },
  })
  api.preferences.list.mockResolvedValue(emptyPage)
  api.dataRequests.list.mockResolvedValue(emptyPage)
  api.retention.list.mockResolvedValue(emptyPage)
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
  expect(screen.getByText("Total grants")).toBeTruthy()
  expect(screen.getByText("1")).toBeTruthy()
})

it("shows an empty state when no access was granted", async () => {
  api.accessGrants.list.mockResolvedValue({
    data: [],
    meta: { page: 1, perPage: 20, total: 0 },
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

  const choicesTab = await screen.findByRole("tab", { name: "Choices" })
  fireEvent.mouseDown(choicesTab)
  fireEvent.click(choicesTab)

  const toggle = await screen.findByLabelText(
    "Use my data to improve the service"
  )
  fireEvent.click(toggle)

  await waitFor(() =>
    expect(api.preferences.update).toHaveBeenCalledWith("pref-1", {
      enabled: false,
      version: 3,
    })
  )
  await waitFor(() =>
    expect(screen.getByText(/could not be saved|was saved/)).toBeTruthy()
  )
})

it("raises a request about the person's own data", async () => {
  api.dataRequests.create.mockResolvedValue({
    id: "req-1",
    patientId: null,
    requestType: "access",
    details: "Please send me a copy.",
    status: "received",
    dueAt: "2027-01-01T00:00:00Z",
    reasonCode: null,
    resolvedAt: null,
    createdAt: "2026-01-01T00:00:00Z",
  })

  render(<PrivacyPage />)

  const requestsTab = await screen.findByRole("tab", { name: "Requests" })
  fireEvent.mouseDown(requestsTab)
  fireEvent.click(requestsTab)

  fireEvent.change(await screen.findByLabelText("What do you want?"), {
    target: { value: "access" },
  })
  fireEvent.change(screen.getByLabelText("Anything we should know?"), {
    target: { value: "Please send me a copy." },
  })
  fireEvent.click(screen.getByText("Send request"))

  await waitFor(() =>
    expect(api.dataRequests.create).toHaveBeenCalledWith({
      requestType: "access",
      patientId: undefined,
      details: "Please send me a copy.",
    })
  )
})

it("shows how long each kind of data is kept", async () => {
  api.retention.list.mockResolvedValue({
    data: [
      {
        id: "rule-1",
        version: 1,
        recordKind: "clinical_records",
        jurisdiction: "BD",
        policyVersion: "test-v1",
        retentionDays: 3650,
        action: "delete",
        legalBasis: "Synthetic example.",
        approvedBy: null,
        status: "active",
      },
    ],
    meta: { page: 1, perPage: 20, total: 1 },
  })

  render(<PrivacyPage />)

  const retentionTab = await screen.findByRole("tab", { name: "Retention" })
  fireEvent.mouseDown(retentionTab)
  fireEvent.click(retentionTab)

  expect(await screen.findByText("clinical records")).toBeTruthy()
  expect(screen.getByText(/3650 days/)).toBeTruthy()
})
