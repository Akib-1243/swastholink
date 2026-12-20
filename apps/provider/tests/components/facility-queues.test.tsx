import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { QueuesView } from "@/features/facility-operations"

const workspaceId = "11111111-1111-4111-8111-111111111111"
const requests = vi.hoisted(() => ({ get: vi.fn(), request: vi.fn() }))

vi.mock("@/lib/api/provider-requests", () => ({ providerRequests: requests }))
vi.mock("next/navigation", () => ({ useParams: () => ({ workspaceId }) }))

const meta = { page: 1, perPage: 12, total: 1 }
const BASE = "/api/v1/healthcare-operations/queue-management"

function ticket(status: string, overrides: Record<string, unknown> = {}) {
  return {
    id: "ticket-1",
    version: 3,
    workspaceId,
    departmentId: "dept-1",
    patientId: "patient-1",
    ticketNumber: 7,
    priority: "normal",
    status,
    ...overrides,
  }
}

function renderView() {
  const client = new QueryClient({
    defaultOptions: { queries: { retry: false } },
  })
  return render(
    <QueryClientProvider client={client}>
      <QueuesView />
    </QueryClientProvider>
  )
}

async function loaded() {
  await waitFor(() =>
    expect(screen.queryByRole("status", { name: "Loading" })).toBeNull()
  )
}

beforeEach(() => {
  vi.resetAllMocks()
  requests.get.mockResolvedValue({ data: [ticket("waiting")], meta })
  requests.request.mockResolvedValue({ ...ticket("called"), version: 4 })
})
afterEach(cleanup)

it("lists today's tickets for the workspace and calls a waiting patient", async () => {
  renderView()
  await loaded()

  const [path, options] = requests.get.mock.calls[0]!
  expect(path).toBe(BASE)
  expect(options).toMatchObject({
    query: expect.objectContaining({ workspaceId, page: 1 }),
  })

  fireEvent.click(await screen.findByRole("button", { name: "Call" }))

  await waitFor(() =>
    expect(requests.request).toHaveBeenCalledWith(
      "POST",
      `${BASE}/ticket-1/call`,
      { body: { workspaceId, version: 3 } }
    )
  )
  await waitFor(() =>
    expect(requests.get.mock.calls.length).toBeGreaterThanOrEqual(2)
  )
})

it("offers the next step only: a called ticket can start, not be called again", async () => {
  requests.get.mockResolvedValue({ data: [ticket("called")], meta })
  renderView()
  await loaded()

  expect(screen.getByRole("button", { name: "Start" })).toBeTruthy()
  expect(screen.queryByRole("button", { name: "Call" })).toBeNull()

  fireEvent.click(screen.getByRole("button", { name: "Start" }))
  await waitFor(() =>
    expect(requests.request).toHaveBeenCalledWith(
      "POST",
      `${BASE}/ticket-1/start`,
      { body: { workspaceId, version: 3 } }
    )
  )
})

it("asks before skipping and sends nothing until the second press", async () => {
  renderView()
  await loaded()

  fireEvent.click(await screen.findByRole("button", { name: "Skip" }))
  expect(requests.request).not.toHaveBeenCalled()

  fireEvent.click(screen.getByRole("button", { name: "Yes, skip" }))
  await waitFor(() =>
    expect(requests.request).toHaveBeenCalledWith(
      "POST",
      `${BASE}/ticket-1/skip`,
      { body: { workspaceId, version: 3 } }
    )
  )
})

it("offers no actions on a finished ticket", async () => {
  requests.get.mockResolvedValue({ data: [ticket("done")], meta })
  renderView()
  await loaded()

  for (const name of ["Call", "Start", "Complete", "Skip", "Cancel"]) {
    expect(screen.queryByRole("button", { name })).toBeNull()
  }
  expect(requests.request).not.toHaveBeenCalled()
})
