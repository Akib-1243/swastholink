import { ApiError } from "@swastholink/api-client"
import { cleanup, fireEvent, screen, waitFor } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import { DeviceSettings } from "@/features/sessions"
import { render } from "../render"

const api = vi.hoisted(() => ({
  auth: {
    devices: vi.fn(),
    removeDevice: vi.fn(),
    confirmPassword: vi.fn(),
  },
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: { platform: api },
}))

const devices = [
  {
    id: "device-1",
    label: "Synthetic phone",
    trustStatus: "trusted" as const,
    firstSeenAt: "2026-12-10T07:00:00Z",
    lastSeenAt: "2026-12-18T07:00:00Z",
    isCurrent: false,
  },
  {
    id: "device-2",
    label: "This browser",
    trustStatus: "untrusted" as const,
    firstSeenAt: null,
    lastSeenAt: "2026-12-18T08:00:00Z",
    isCurrent: true,
  },
]

beforeEach(() => {
  vi.resetAllMocks()
  api.auth.devices.mockResolvedValue({ data: devices })
  api.auth.removeDevice.mockResolvedValue(undefined)
  api.auth.confirmPassword.mockResolvedValue({
    status: "ok",
    confirmedAt: "2026-12-18T09:00:00Z",
  })
})
afterEach(cleanup)

it("lists devices and removes one that is not current", async () => {
  render(<DeviceSettings />)

  expect(await screen.findByText("Synthetic phone")).toBeTruthy()
  expect(screen.getByText("This browser")).toBeTruthy()
  expect(screen.getByText("Current device")).toBeTruthy()
  expect(
    screen.queryByRole("button", { name: "Remove This browser" })
  ).toBeNull()

  fireEvent.click(
    screen.getByRole("button", { name: "Remove Synthetic phone" })
  )
  await waitFor(() =>
    expect(api.auth.removeDevice).toHaveBeenCalledWith("device-1")
  )
  await screen.findByText("Device removed and signed out.")
  await waitFor(() => expect(api.auth.devices).toHaveBeenCalledTimes(2))
})

it("asks for the password when device removal needs recent confirmation", async () => {
  api.auth.removeDevice.mockRejectedValueOnce(
    Object.assign(Object.create(ApiError.prototype), { status: 403 })
  )
  render(<DeviceSettings />)

  fireEvent.click(
    await screen.findByRole("button", { name: "Remove Synthetic phone" })
  )
  await screen.findByText("Confirm your password")
  expect(
    screen.getByText(
      "Recent authentication is required before removing devices."
    )
  ).toBeTruthy()
  fireEvent.change(screen.getByLabelText("Current password"), {
    target: { value: "synthetic" },
  })
  fireEvent.click(screen.getByRole("button", { name: "Confirm password" }))
  await waitFor(() =>
    expect(api.auth.confirmPassword).toHaveBeenCalledWith("synthetic")
  )
  await screen.findByText("Identity confirmed. You may now remove devices.")
  await waitFor(() =>
    expect(screen.queryByText("Confirm your password")).toBeNull()
  )
})

it("shows the server message when the current device or a missing device is refused", async () => {
  api.auth.removeDevice
    .mockRejectedValueOnce(
      Object.assign(Object.create(ApiError.prototype), {
        status: 409,
        message: "Sign out to remove the device you are using.",
      })
    )
    .mockRejectedValueOnce(
      Object.assign(Object.create(ApiError.prototype), {
        status: 404,
        message: "Not found.",
      })
    )
  render(<DeviceSettings />)

  const remove = await screen.findByRole("button", {
    name: "Remove Synthetic phone",
  })
  fireEvent.click(remove)
  await screen.findByText("Sign out to remove the device you are using.")
  fireEvent.click(remove)
  await screen.findByText("Not found.")
})

it("shows an empty state when no device is recorded", async () => {
  api.auth.devices.mockResolvedValue({ data: [] })
  render(<DeviceSettings />)

  await screen.findByText("No devices are recorded for your account.")
})

it("offers a retry when devices cannot be loaded", async () => {
  api.auth.devices.mockRejectedValueOnce(new Error("network down"))
  render(<DeviceSettings />)

  await screen.findByText("Could not load your devices.")
})
