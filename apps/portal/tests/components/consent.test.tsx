import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { ConsentList } from "@/features/consent"

const api = vi.hoisted(() => ({
  list: vi.fn(),
  participations: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: vi.fn(), push: vi.fn() }),
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    platform: { identity: { participations: api.participations } },
    privacy: { consent: { list: api.list } },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function consent(overrides: Record<string, unknown> = {}) {
  return {
    id: "consent-1",
    patient: { id: "patient", displayName: "Pat Patient" },
    recipient: { kind: "workspace", id: "workspace-1", name: "City Clinic" },
    purpose: "treatment",
    status: "active",
    validFrom: "2026-01-01T00:00:00Z",
    validUntil: "2099-01-01T00:00:00Z",
    revokedAt: null,
    scopes: [{ recordKind: "diagnosis", recordId: null, action: "read" }],
    ...overrides,
  }
}

function page(data: unknown[]) {
  return { data, meta: { page: 1, perPage: 20, total: data.length } }
}

const show = async (props: { page: number }) =>
  render(
    <QueryClientProvider client={new QueryClient()}>
      {await ConsentList(props)}
    </QueryClientProvider>
  )

it("lists the signed-in patient's own consents", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([consent()]))

  await show({ page: 1 })

  expect(api.list).toHaveBeenCalledWith({
    patientId: "patient",
    page: 1,
    perPage: 20,
    status: undefined,
  })
  expect(screen.getByText("City Clinic")).toBeTruthy()
  expect(screen.getByText("Active")).toBeTruthy()
  expect(screen.getByText(/Treatment · until/)).toBeTruthy()
})

it("does not read any consent without an active patient profile", async () => {
  api.participations.mockResolvedValue([])

  await show({ page: 1 })

  expect(api.list).not.toHaveBeenCalled()
  expect(screen.getByRole("alert")).toBeTruthy()
})

it("says there are no consents yet", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([]))

  await show({ page: 1 })

  expect(screen.getByText("No consents yet")).toBeTruthy()
})

it("shows a withdrawn consent as withdrawn and offers no withdrawal", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([consent({ status: "revoked" })]))

  await show({ page: 1 })

  expect(screen.getByText("Withdrawn")).toBeTruthy()
  expect(
    screen.queryByRole("button", { name: "Withdraw consent" })
  ).toBeNull()
})

it("shows a request that is still waiting for an answer", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([consent({ status: "requested" })]))

  await show({ page: 1 })

  expect(screen.getByText("Waiting for your answer")).toBeTruthy()
})
