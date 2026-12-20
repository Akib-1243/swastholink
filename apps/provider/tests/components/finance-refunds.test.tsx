import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { FinanceRefundsView } from "@/features/finance"

const workspaceId = "11111111-1111-4111-8111-111111111111"
const requests = vi.hoisted(() => ({ get: vi.fn(), request: vi.fn() }))

vi.mock("@/lib/api/provider-requests", () => ({ providerRequests: requests }))
vi.mock("next/navigation", () => ({ useParams: () => ({ workspaceId }) }))

const meta = { page: 1, perPage: 12, total: 1 }

function refund(status: string, overrides: Record<string, unknown> = {}) {
  return {
    id: "refund-1",
    paymentId: "pay-1",
    currency: "BDT",
    amountMinor: 200000,
    reasonCode: "duplicate_charge",
    status,
    version: 3,
    ...overrides,
  }
}

function renderView() {
  const client = new QueryClient({
    defaultOptions: { queries: { retry: false } },
  })
  return render(
    <QueryClientProvider client={client}>
      <FinanceRefundsView />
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
  requests.get.mockResolvedValue({ data: [refund("approved")], meta })
  requests.request.mockResolvedValue({ ...refund("succeeded"), version: 4 })
})
afterEach(cleanup)

it("completes an approved refund for the workspace after the second press", async () => {
  renderView()

  fireEvent.click(
    await screen.findByRole("button", { name: "Complete refund" })
  )
  expect(requests.request).not.toHaveBeenCalled()

  fireEvent.click(screen.getByRole("button", { name: "Yes, complete refund" }))

  await waitFor(() =>
    expect(requests.request).toHaveBeenCalledWith(
      "POST",
      "/api/v1/finance/refunds/refund-1/complete",
      { body: { workspaceId, version: 3 } }
    )
  )
  await waitFor(() =>
    expect(requests.get.mock.calls.length).toBeGreaterThanOrEqual(2)
  )
  const [path, options] = requests.get.mock.calls[0]!
  expect(path).toBe("/api/v1/finance/refunds")
  expect(options).toMatchObject({
    query: expect.objectContaining({ workspaceId, page: 1 }),
  })
})

it("keeps the refund unchanged when the second press is cancelled", async () => {
  renderView()

  fireEvent.click(
    await screen.findByRole("button", { name: "Complete refund" })
  )
  fireEvent.click(screen.getByRole("button", { name: "Keep it" }))

  expect(screen.getByRole("button", { name: "Complete refund" })).toBeTruthy()
  expect(requests.request).not.toHaveBeenCalled()
})

it("offers no completion on a requested, declined, succeeded or failed refund", async () => {
  for (const status of ["requested", "declined", "succeeded", "failed"]) {
    requests.get.mockResolvedValue({ data: [refund(status)], meta })
    renderView()
    await loaded()
    expect(requests.get).toHaveBeenCalled()
    expect(screen.queryByRole("button", { name: "Complete refund" })).toBeNull()
    cleanup()
  }
  expect(requests.request).not.toHaveBeenCalled()
})
