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

const transport = vi.hoisted(() => ({
  get: vi.fn(),
  request: vi.fn(),
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: { transport },
}))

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

beforeEach(() => {
  vi.resetAllMocks()
  vi.stubGlobal("confirm", () => true)
  transport.get.mockResolvedValue({ data: [refund("approved")], meta })
  transport.request.mockResolvedValue({ ...refund("succeeded"), version: 4 })
})
afterEach(() => {
  cleanup()
  vi.unstubAllGlobals()
})

it("completes an approved refund with its version and reloads the board", async () => {
  renderView()

  fireEvent.click(
    await screen.findByRole("button", { name: "Complete refund" })
  )

  await waitFor(() =>
    expect(transport.request).toHaveBeenCalledWith(
      "POST",
      "/api/v1/finance/refunds/refund-1/complete",
      { body: { version: 3 } }
    )
  )
  await waitFor(() =>
    expect(transport.get.mock.calls.length).toBeGreaterThanOrEqual(2)
  )
  const [path, options] = transport.get.mock.calls[0]!
  expect(path).toBe("/api/v1/finance/refunds")
  expect(options).toMatchObject({ query: { page: 1, perPage: 12 } })
})

it("offers no completion on a requested, declined, succeeded or failed refund", async () => {
  for (const status of ["requested", "declined", "succeeded", "failed"]) {
    transport.get.mockResolvedValue({ data: [refund(status)], meta })
    renderView()
    // The card's title is the first text field of the row (the payment id).
    expect((await screen.findAllByText("pay-1")).length).toBeGreaterThan(0)
    expect(screen.queryByRole("button", { name: "Complete refund" })).toBeNull()
    cleanup()
  }
  expect(transport.request).not.toHaveBeenCalled()
})
