import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import { cleanup, render, screen } from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { MessageThreadDetail, MessageThreadList } from "@/features/messaging"

const api = vi.hoisted(() => ({
  listThreads: vi.fn(),
  getThread: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: vi.fn(), push: vi.fn() }),
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    sharedServices: {
      messaging: {
        listThreads: api.listThreads,
        getThread: api.getThread,
      },
    },
  }),
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function thread(overrides: Record<string, unknown> = {}) {
  return {
    id: "thread-1",
    version: 1,
    patientId: "patient",
    workspaceId: null,
    subject: "Question about my results",
    status: "open",
    lastMessageAt: "2026-01-10T08:00:00Z",
    createdAt: "2026-01-09T08:00:00Z",
    ...overrides,
  }
}

function message(overrides: Record<string, unknown> = {}) {
  return {
    id: "message-1",
    version: 1,
    threadId: "thread-1",
    senderUserId: "patient",
    body: "When will my results be ready?",
    sentAt: "2026-01-09T08:00:00Z",
    attachments: [],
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

it("lists the conversations the account takes part in", async () => {
  api.listThreads.mockResolvedValue(page([thread()]))

  await show(await MessageThreadList({ page: 1 }))

  expect(api.listThreads).toHaveBeenCalledWith({ page: 1, perPage: 20 })
  expect(screen.getByText("Question about my results")).toBeTruthy()
  expect(screen.getByText("Open")).toBeTruthy()
})

it("says there are no messages yet", async () => {
  api.listThreads.mockResolvedValue(page([]))

  await show(await MessageThreadList({ page: 1 }))

  expect(screen.getByText("No messages yet")).toBeTruthy()
})

it("offers a way back to the first page when a later page is empty", async () => {
  api.listThreads.mockResolvedValue(page([]))

  await show(await MessageThreadList({ page: 3 }))

  expect(screen.getByText("Nothing on this page")).toBeTruthy()
})

it("reports a failed load", async () => {
  api.listThreads.mockRejectedValue(new Error("unavailable"))

  await show(await MessageThreadList({ page: 1 }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(screen.getByText("Your messages could not be loaded")).toBeTruthy()
})

it("reads one conversation with the messages sent", async () => {
  api.getThread.mockResolvedValue({
    thread: thread(),
    participants: [{ id: "doctor", name: "Dr. Dot Doctor" }],
    messages: [message()],
    unreadCount: 0,
    meta: { page: 1, perPage: 20, total: 1 },
  })

  await show(await MessageThreadDetail({ id: "thread-1" }))

  expect(api.getThread).toHaveBeenCalledWith("thread-1")
  expect(screen.getByText("Question about my results")).toBeTruthy()
  expect(screen.getByText("With Dr. Dot Doctor")).toBeTruthy()
  expect(screen.getByText("When will my results be ready?")).toBeTruthy()
})

it("says a conversation has no messages yet", async () => {
  api.getThread.mockResolvedValue({
    thread: thread(),
    participants: [],
    messages: [],
    unreadCount: 0,
    meta: { page: 1, perPage: 20, total: 0 },
  })

  await show(await MessageThreadDetail({ id: "thread-1" }))

  expect(screen.getByText("No messages yet")).toBeTruthy()
  expect(
    screen.getByText("No other people on this conversation yet.")
  ).toBeTruthy()
})

it("reports a failed load of one conversation", async () => {
  api.getThread.mockRejectedValue(new Error("unavailable"))

  await show(await MessageThreadDetail({ id: "thread-1" }))

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(
    screen.getByText("This conversation could not be loaded")
  ).toBeTruthy()
})
