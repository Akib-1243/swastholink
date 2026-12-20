import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { WebhookDeliveriesView } from "@/features/platform-management"

const api = vi.hoisted(() => ({
  deliveries: {
    list: vi.fn(),
    retry: vi.fn(),
  },
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: { sharedServices: { webhooks: { deliveries: api.deliveries } } },
}))

const meta = { page: 1, perPage: 20, total: 1 }
const failed = {
  id: "delivery-1",
  subscriptionId: "sub-1",
  outboxEventId: "event-1",
  eventType: "appointment.confirmed",
  targetUrl: "https://partner.test/hooks/clinical",
  status: "failed",
  attempts: 5,
  responseCode: 500,
  nextAttemptAt: null,
  deliveredAt: null,
  createdAt: "2026-12-20T09:00:00Z",
}

function renderView() {
  const client = new QueryClient({
    defaultOptions: { queries: { retry: false } },
  })
  return render(
    <QueryClientProvider client={client}>
      <WebhookDeliveriesView />
    </QueryClientProvider>
  )
}

beforeEach(() => {
  vi.resetAllMocks()
  api.deliveries.list.mockResolvedValue({ data: [failed], meta })
  api.deliveries.retry.mockResolvedValue({
    ...failed,
    status: "pending",
    attempts: 0,
  })
})
afterEach(cleanup)

it("lists failed webhook deliveries with their attempts and response code", async () => {
  renderView()

  expect(await screen.findByText("appointment.confirmed")).toBeTruthy()
  expect(screen.getByText("https://partner.test/hooks/clinical")).toBeTruthy()
  expect(screen.getByText("5 attempts")).toBeTruthy()
  expect(screen.getByText("HTTP 500")).toBeTruthy()
  expect(api.deliveries.list).toHaveBeenCalledWith({
    status: "failed",
    page: 1,
    perPage: 20,
  })
})

it("retries a failed delivery and reloads the list", async () => {
  renderView()

  fireEvent.click(await screen.findByRole("button", { name: "Retry" }))

  await waitFor(() =>
    expect(api.deliveries.retry).toHaveBeenCalledWith("delivery-1")
  )
  expect(await screen.findByText(/re-queued/i)).toBeTruthy()
  await waitFor(() => expect(api.deliveries.list).toHaveBeenCalledTimes(2))
})

it("shows the empty state when nothing matches", async () => {
  api.deliveries.list.mockResolvedValue({
    data: [],
    meta: { page: 1, perPage: 20, total: 0 },
  })

  renderView()

  expect(
    await screen.findByText("No deliveries match these filters.")
  ).toBeTruthy()
})

it("does not offer retry for a delivery that is not failed", async () => {
  api.deliveries.list.mockResolvedValue({
    data: [
      {
        ...failed,
        status: "delivered",
        responseCode: 200,
        deliveredAt: "2026-12-20T09:05:00Z",
      },
    ],
    meta,
  })

  renderView()

  expect(await screen.findByText("appointment.confirmed")).toBeTruthy()
  expect(screen.queryByRole("button", { name: "Retry" })).toBeNull()
})
