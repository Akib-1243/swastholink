import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { SupportTicketDetail, SupportTicketList } from "@/features/support"

const api = vi.hoisted(() => ({
  listTickets: vi.fn(),
  getTicket: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: vi.fn(), push: vi.fn() }),
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    sharedServices: {
      support: {
        listTickets: api.listTickets,
        getTicket: api.getTicket,
      },
    },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function ticket(overrides: Record<string, unknown> = {}) {
  return {
    id: "ticket-1",
    version: 1,
    requesterId: "account-1",
    workspaceId: null,
    category: "billing",
    subject: "I was charged twice",
    body: "My card shows two charges for the same visit.",
    status: "open",
    priority: "normal",
    resolvedAt: null,
    createdAt: "2026-01-10T08:00:00Z",
    ...overrides,
  }
}

function message(overrides: Record<string, unknown> = {}) {
  return {
    id: "message-1",
    version: 1,
    ticketId: "ticket-1",
    authorUserId: "account-1",
    body: "Here is a photo of the receipt.",
    sentAt: "2026-01-11T08:00:00Z",
    ...overrides,
  }
}

function page(data: unknown[]) {
  return { data, meta: { page: 1, perPage: 20, total: data.length } }
}

const show = async (element: React.ReactElement) =>
  render(
    <QueryClientProvider client={new QueryClient()}>
      {element}
    </QueryClientProvider>
  )

it("lists the requests the account raised", async () => {
  api.listTickets.mockResolvedValue(page([ticket()]))

  await show(await SupportTicketList({ page: 1 }))

  expect(api.listTickets).toHaveBeenCalledWith({ page: 1, perPage: 20 })
  expect(screen.getByText("I was charged twice")).toBeTruthy()
  expect(screen.getByText("Billing")).toBeTruthy()
  expect(screen.getByText("Open")).toBeTruthy()
})

it("says there are no support requests yet", async () => {
  api.listTickets.mockResolvedValue(page([]))

  await show(await SupportTicketList({ page: 1 }))

  expect(screen.getByText("No support requests yet")).toBeTruthy()
  expect(screen.getByRole("link", { name: "Ask for help" })).toBeTruthy()
})

it("offers a way back to the first page when a later page is empty", async () => {
  api.listTickets.mockResolvedValue(page([]))

  await show(await SupportTicketList({ page: 3 }))

  expect(screen.getByText("Nothing on this page")).toBeTruthy()
})

it("reports a failed load", async () => {
  api.listTickets.mockRejectedValue(new Error("unavailable"))

  await show(await SupportTicketList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(
    screen.getByText("Your support requests could not be loaded")
  ).toBeTruthy()
})

it("reads one request with the messages on it", async () => {
  api.getTicket.mockResolvedValue({
    ticket: ticket(),
    messages: [message()],
    meta: { page: 1, perPage: 20, total: 1 },
  })

  await show(await SupportTicketDetail({ id: "ticket-1" }))

  expect(api.getTicket).toHaveBeenCalledWith("ticket-1")
  expect(screen.getByText("I was charged twice")).toBeTruthy()
  expect(screen.getByText("Here is a photo of the receipt.")).toBeTruthy()
})

it("says a request has no messages yet", async () => {
  api.getTicket.mockResolvedValue({
    ticket: ticket(),
    messages: [],
    meta: { page: 1, perPage: 20, total: 0 },
  })

  await show(await SupportTicketDetail({ id: "ticket-1" }))

  expect(screen.getByText("No messages yet")).toBeTruthy()
})

it("reports a failed load of one request", async () => {
  api.getTicket.mockRejectedValue(new Error("unavailable"))

  await show(await SupportTicketDetail({ id: "ticket-1" }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(
    screen.getByText("This support request could not be loaded")
  ).toBeTruthy()
})
