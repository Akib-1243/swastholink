import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { ConsentList } from "@/features/consent"

const api = vi.hoisted(() => ({
  list: vi.fn(),
  participations: vi.fn(),
  grant: vi.fn(),
  revoke: vi.fn(),
}))
const refresh = vi.hoisted(() => vi.fn())
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh, push: vi.fn() }),
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: {
    privacy: {
      consent: {
        grant: api.grant,
        revoke: api.revoke,
      },
    },
  },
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
  expect(screen.queryByRole("button", { name: "Withdraw consent" })).toBeNull()
})

it("shows a request that is still waiting for an answer", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([consent({ status: "requested" })]))

  await show({ page: 1 })

  expect(screen.getByText("Waiting for your answer")).toBeTruthy()
})

it("does not offer workspace write scopes to a professional recipient", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(
    page([
      consent({
        recipient: {
          kind: "professional",
          id: "professional-1",
          name: "Dr Synthetic Provider",
        },
      }),
    ])
  )

  await show({ page: 1 })

  expect(
    screen.queryByRole("button", {
      name: "Grant visit, note, and prescription access",
    })
  ).toBeNull()
  expect(screen.getByRole("button", { name: "Withdraw consent" })).toBeTruthy()
})

it("reviews the recipient, expiry, and selected scopes before replacing consent", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(
    page([
      consent({
        scopes: [
          { recordKind: "diagnosis", recordId: null, action: "read" },
          { recordKind: "allergy", recordId: null, action: "read" },
        ],
      }),
    ])
  )
  api.revoke.mockResolvedValue(consent({ status: "revoked" }))
  api.grant.mockResolvedValue(consent())

  await show({ page: 1 })

  fireEvent.click(
    screen.getByRole("button", {
      name: "Grant visit, note, and prescription access",
    })
  )

  expect(screen.getAllByText("City Clinic")).toHaveLength(2)
  expect(screen.getByText("1 Jan 2099, 06:00 (Dhaka)")).toBeTruthy()
  expect(
    screen.getByText("Encounters, clinical notes, and prescriptions")
  ).toBeTruthy()
  expect(screen.getByRole("checkbox", { name: "Allergy" })).toBeTruthy()
  expect(api.revoke).not.toHaveBeenCalled()
  expect(api.grant).not.toHaveBeenCalled()

  fireEvent.click(screen.getByRole("checkbox", { name: "Allergy" }))
  fireEvent.click(
    screen.getByRole("checkbox", {
      name: /I confirm withdrawing the current consent/,
    })
  )
  fireEvent.click(
    screen.getByRole("button", { name: "Withdraw and grant access" })
  )

  await waitFor(() => expect(api.grant).toHaveBeenCalledTimes(1))
  expect(api.revoke).toHaveBeenCalledWith("consent-1")
  const revokeOrder = api.revoke.mock.invocationCallOrder[0]
  const grantOrder = api.grant.mock.invocationCallOrder[0]
  if (revokeOrder === undefined || grantOrder === undefined) {
    throw new Error(
      "Expected both consent API calls to have an invocation order"
    )
  }
  expect(revokeOrder).toBeLessThan(grantOrder)
  expect(api.grant).toHaveBeenCalledWith({
    patientId: "patient",
    purpose: "treatment",
    validUntil: "2099-01-01T00:00:00Z",
    scopes: [
      { recordKind: "diagnosis", action: "read" },
      { recordKind: "encounter", action: "write" },
      { recordKind: "clinical_note", action: "write" },
      { recordKind: "prescription", action: "write" },
    ],
    recipientWorkspaceId: "workspace-1",
    confirmed: true,
  })
})

it("retries only grant creation after the existing consent was withdrawn", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([consent()]))
  api.revoke.mockResolvedValue(consent({ status: "revoked" }))
  api.grant
    .mockRejectedValueOnce(new Error("synthetic grant failure"))
    .mockResolvedValueOnce(consent())

  await show({ page: 1 })

  fireEvent.click(
    screen.getByRole("button", {
      name: "Grant visit, note, and prescription access",
    })
  )
  fireEvent.click(
    screen.getByRole("checkbox", {
      name: /I confirm withdrawing the current consent/,
    })
  )
  fireEvent.click(
    screen.getByRole("button", { name: "Withdraw and grant access" })
  )

  expect(
    await screen.findByText(
      /read-only consent has been withdrawn, but the new write access was not granted/
    )
  ).toBeTruthy()
  fireEvent.click(
    screen.getByRole("button", { name: "Retry clinical write grant" })
  )

  await waitFor(() => expect(api.grant).toHaveBeenCalledTimes(2))
  expect(api.revoke).toHaveBeenCalledTimes(1)
  expect((await screen.findByRole("status")).textContent).toContain(
    "Encounter, clinical note, and prescription write access has been granted."
  )
})

it("preserves withdrawal without creating a replacement grant", async () => {
  api.participations.mockResolvedValue([
    { id: "patient", kind: "patient", status: "active" },
  ])
  api.list.mockResolvedValue(page([consent()]))
  api.revoke.mockResolvedValue(consent({ status: "revoked" }))

  await show({ page: 1 })

  fireEvent.click(screen.getByRole("button", { name: "Withdraw consent" }))

  expect((await screen.findByRole("status")).textContent).toContain(
    "This consent has been withdrawn."
  )
  expect(api.revoke).toHaveBeenCalledWith("consent-1")
  expect(api.grant).not.toHaveBeenCalled()
})
