import { QueryClient, QueryClientProvider } from "@tanstack/react-query"
import {
  cleanup,
  fireEvent,
  render,
  screen,
  waitFor,
} from "@testing-library/react"
import { afterEach, expect, it, vi } from "vitest"
import { NotificationsInbox } from "@/features/notifications"
import { NotificationList } from "@/features/notifications/components/notification-list"

const api = vi.hoisted(() => ({
  list: vi.fn(),
  markRead: vi.fn(),
}))
vi.mock("server-only", () => ({}))
vi.mock("next/navigation", () => ({
  useRouter: () => ({ refresh: vi.fn(), push: vi.fn() }),
}))
vi.mock("@/lib/api/server", () => ({
  createServerApiClient: async () => ({
    sharedServices: { notifications: { list: api.list } },
  }),
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: { sharedServices: { notifications: api } },
}))

afterEach(() => {
  cleanup()
  vi.resetAllMocks()
})

function notification(overrides: Record<string, unknown> = {}) {
  return {
    id: "notification-1",
    category: "appointment",
    title: "Appointment confirmed",
    body: "Your visit on 15 January is booked.",
    actionUrl: null,
    readAt: null,
    createdAt: "2026-01-10T08:00:00Z",
    ...overrides,
  }
}

function page(data: unknown[], overrides: Record<string, unknown> = {}) {
  return {
    data,
    meta: { page: 1, perPage: 20, total: data.length, ...overrides },
  }
}

it("refreshes the live inbox after the account marks a notification as read", async () => {
  api.list
    .mockResolvedValueOnce(page([notification()]))
    .mockResolvedValueOnce(
      page([notification({ readAt: "2026-01-10T09:00:00Z" })])
    )
  api.markRead.mockResolvedValue(notification())

  render(
    <QueryClientProvider client={new QueryClient()}>
      <NotificationsInbox />
    </QueryClientProvider>
  )

  fireEvent.click(
    await screen.findByRole("button", {
      name: "Mark as read: Appointment confirmed",
    })
  )
  await waitFor(() =>
    expect(api.markRead).toHaveBeenCalledWith("notification-1")
  )
  expect(await screen.findByText("Read")).toBeTruthy()
  expect(api.list).toHaveBeenCalledTimes(2)
})

const show = async (props: { page: number; unread?: boolean }) =>
  render(
    <QueryClientProvider client={new QueryClient()}>
      {await NotificationList(props)}
    </QueryClientProvider>
  )

it("lists the account's own notifications", async () => {
  api.list.mockResolvedValue(page([notification()]))

  await show({ page: 1 })

  expect(api.list).toHaveBeenCalledWith({
    status: undefined,
    page: 1,
    perPage: 20,
  })
  expect(screen.getByText("Appointment confirmed")).toBeTruthy()
  expect(screen.getByText("Your visit on 15 January is booked.")).toBeTruthy()
  expect(screen.getByText("New")).toBeTruthy()
  expect(screen.getByText("Appointment")).toBeTruthy()
})

it("asks for unread notifications only when asked", async () => {
  api.list.mockResolvedValue(page([]))

  await show({ page: 1, unread: true })

  expect(api.list).toHaveBeenCalledWith({
    status: "unread",
    page: 1,
    perPage: 20,
  })
  expect(
    screen.getByText("Everything has been read. There is nothing new.")
  ).toBeTruthy()
})

it("says there are no notifications yet", async () => {
  api.list.mockResolvedValue(page([]))

  await show({ page: 1 })

  expect(screen.getByText("No notifications yet")).toBeTruthy()
})

it("offers a way back to the first page when a later page is empty", async () => {
  api.list.mockResolvedValue(page([]))

  await show({ page: 3 })

  expect(screen.getByText("Nothing on this page")).toBeTruthy()
  expect(
    screen.getByRole("link", { name: "Return to first page" })
  ).toBeTruthy()
})

it("shows a read notification without the mark-as-read action", async () => {
  api.list.mockResolvedValue(
    page([notification({ readAt: "2026-01-10T09:00:00Z" })])
  )

  await show({ page: 1 })

  expect(screen.queryByRole("button", { name: "Mark as read" })).toBeNull()
  expect(screen.queryByText("New")).toBeNull()
})

it("offers the mark-as-read action for an unread notification", async () => {
  api.list.mockResolvedValue(page([notification()]))

  await show({ page: 1 })

  expect(screen.getByRole("button", { name: "Mark as read" })).toBeTruthy()
})

it("pages through results", async () => {
  api.list.mockResolvedValue(page([notification()], { page: 1, total: 40 }))

  await show({ page: 1 })

  expect(screen.getByText("Page 1 of 2")).toBeTruthy()
  expect(screen.getByRole("link", { name: "Go to next page" })).toBeTruthy()
  expect(screen.queryByRole("link", { name: "Go to previous page" })).toBeNull()
})

it("reports a failed load", async () => {
  api.list.mockRejectedValue(new Error("unavailable"))

  await show({ page: 1 })

  expect(screen.getByRole("alert")).toBeTruthy()
  expect(
    screen.getByText("Your notifications could not be loaded")
  ).toBeTruthy()
})
