import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { cleanup, render, screen } from "@testing-library/react"
import { ApiError } from "@swastholink/api-client"
import { afterEach, expect, it, vi } from "vitest"
import { RecordShareList, SharedRecordView } from "@/features/sharing"

const api = vi.hoisted(() => ({
  list: vi.fn(),
  resolve: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: vi.fn(), push: vi.fn() }),
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    privacy: { sharing: { list: api.list, resolve: api.resolve } },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function share(overrides: Record<string, unknown> = {}) {
  return {
    id: "share-1",
    consentId: "consent-1",
    recipient: { kind: "workspace", id: "workspace-1", name: "City Clinic" },
    status: "active",
    recordIds: ["record-1", "record-2"],
    createdAt: "2026-01-01T00:00:00Z",
    expiresAt: "2099-01-01T00:00:00Z",
    revokedAt: null,
    ...overrides,
  }
}

const show = async (props: { page: number }) =>
  render(
    <QueryClientProvider client={new QueryClient()}>
      {await RecordShareList(props)}
    </QueryClientProvider>
  )

it("lists the patient's own shared links", async () => {
  api.list.mockResolvedValue({
    data: [share()],
    meta: { page: 1, perPage: 20, total: 1 },
  })

  await show({ page: 1 })

  expect(screen.getByText("City Clinic")).toBeTruthy()
  expect(screen.getByText("Active")).toBeTruthy()
  expect(screen.getByText(/2 records/)).toBeTruthy()
  expect(
    screen.getByRole("button", { name: "Withdraw share" })
  ).toBeTruthy()
})

it("says there are no shared links", async () => {
  api.list.mockResolvedValue({
    data: [],
    meta: { page: 1, perPage: 20, total: 0 },
  })

  await show({ page: 1 })

  expect(screen.getByText("No shared links")).toBeTruthy()
})

it("offers no withdrawal for a share that has ended", async () => {
  api.list.mockResolvedValue({
    data: [share({ status: "revoked" })],
    meta: { page: 1, perPage: 20, total: 1 },
  })

  await show({ page: 1 })

  expect(screen.getByText("Withdrawn")).toBeTruthy()
  expect(
    screen.queryByRole("button", { name: "Withdraw share" })
  ).toBeNull()
})

it("reports a share that is not available rather than showing nothing", async () => {
  api.resolve.mockRejectedValue(new ApiError({ status: 404 }))

  render(await SharedRecordView({ token: "unknown-token" }))

  expect(screen.getByText("This shared record is not available")).toBeTruthy()
})

it("shows the records a patient shared", async () => {
  api.resolve.mockResolvedValue({
    patient: {
      id: "patient",
      displayName: "Pat Patient",
      birthDate: "1990-01-01",
      administrativeGender: "female",
      access: "consented",
      version: 1,
    },
    purpose: "treatment",
    expiresAt: "2099-01-01T00:00:00Z",
    records: [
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
  })

  render(await SharedRecordView({ token: "a-token" }))

  expect(screen.getByText("Pat Patient")).toBeTruthy()
  expect(screen.getByText("Type 2 diabetes")).toBeTruthy()
})
