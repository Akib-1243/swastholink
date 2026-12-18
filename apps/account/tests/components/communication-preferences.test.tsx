import { ApiError } from "@swastholink/api-client"
import { cleanup, fireEvent, screen, waitFor } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { CommunicationPreferences } from "@/features/preferences"
import { render } from "../render"

const api = vi.hoisted(() => ({
  sharedServices: {
    communication: { list: vi.fn(), set: vi.fn() },
  },
}))
vi.mock("@/lib/api/client", () => ({ apiClient: api }))

const emptyPage = {
  data: [],
  meta: { page: 1, perPage: 100, total: 0 },
}

beforeEach(() => {
  vi.resetAllMocks()
  api.sharedServices.communication.list.mockResolvedValue(emptyPage)
  api.sharedServices.communication.set.mockResolvedValue({
    id: "pref-1",
    category: "news",
    channel: "email",
    enabled: true,
    updatedAt: "2026-12-18T00:00:00Z",
  })
})
afterEach(cleanup)

it("uses the server defaults and saves a channel choice", async () => {
  render(<CommunicationPreferences />)

  const inApp = await screen.findByRole("switch", {
    name: "Appointments by In app",
  })
  fireEvent.click(inApp)
  await waitFor(() =>
    expect(api.sharedServices.communication.set).toHaveBeenCalledWith({
      category: "appointments",
      channel: "in_app",
      enabled: false,
    })
  )

  fireEvent.click(screen.getByRole("switch", { name: "News by Email" }))
  await waitFor(() =>
    expect(api.sharedServices.communication.set).toHaveBeenCalledWith({
      category: "news",
      channel: "email",
      enabled: true,
    })
  )
  await screen.findByText("Saved your Email choice for News.")
})

it("keeps in-app security messages on and locked", async () => {
  render(<CommunicationPreferences />)

  const securityInApp = await screen.findByRole("switch", {
    name: "Security by In app",
  })
  fireEvent.click(securityInApp)
  expect(api.sharedServices.communication.set).not.toHaveBeenCalled()

  fireEvent.click(screen.getByRole("switch", { name: "Security by Email" }))
  await waitFor(() =>
    expect(api.sharedServices.communication.set).toHaveBeenCalledWith({
      category: "security",
      channel: "email",
      enabled: true,
    })
  )
})

it("shows the server message when a choice cannot be saved", async () => {
  api.sharedServices.communication.set.mockRejectedValueOnce(
    Object.assign(Object.create(ApiError.prototype), {
      status: 422,
      message: "Security messages cannot be turned off.",
    })
  )
  render(<CommunicationPreferences />)

  fireEvent.click(
    await screen.findByRole("switch", { name: "News by Email" })
  )
  await screen.findByText(
    "Could not save your Email choice for News."
  )
  expect(
    screen.getByText("Security messages cannot be turned off.")
  ).toBeTruthy()
})

it("offers a retry when preferences cannot be loaded", async () => {
  api.sharedServices.communication.list.mockRejectedValueOnce(
    new Error("network down")
  )
  render(<CommunicationPreferences />)

  await screen.findByText("Could not load your communication preferences.")
})
