import { ApiError } from "@swastholink/api-client"
import { cleanup, fireEvent, waitFor } from "@testing-library/react"
import { afterEach, beforeEach, expect, it, vi } from "vitest"
import {
  AuthenticatorSettings,
  BackupCodesSettings,
  MfaChallengeForm,
  MfaSettings,
  RecoveryOptions,
} from "@/features/authentication"
import { render } from "../render"

const navigation = vi.hoisted(() => ({ search: new URLSearchParams() }))
const api = vi.hoisted(() => ({
  mfaStatus: vi.fn(),
  mfaSetup: vi.fn(),
  mfaConfirm: vi.fn(),
  mfaDisable: vi.fn(),
  mfaRecoveryCodes: vi.fn(),
  verifyMfa: vi.fn(),
  confirmPassword: vi.fn(),
}))
vi.mock("next/navigation", () => ({
  useSearchParams: () => navigation.search,
}))
vi.mock("@/lib/api/client", () => ({
  apiClient: { platform: { auth: api } },
}))

const assign = vi.fn()

beforeEach(() => {
  vi.resetAllMocks()
  navigation.search = new URLSearchParams()
  vi.stubGlobal("location", { ...window.location, hash: "", assign })
})
afterEach(() => {
  cleanup()
  vi.unstubAllGlobals()
})

it("verifies the code and completes a sign-in that asked for a second step", async () => {
  api.verifyMfa.mockResolvedValue({ sessionId: "session-1" })
  navigation.search = new URLSearchParams({ returnTo: "/portal/appointments" })
  const view = render(<MfaChallengeForm />)

  fireEvent.change(view.getByLabelText(/^Verification code$/), {
    target: { value: " 123456 " },
  })
  fireEvent.click(view.getByRole("button", { name: "Verify and sign in" }))

  await waitFor(() => expect(api.verifyMfa).toHaveBeenCalledWith("123456"))
  await waitFor(() =>
    expect(assign).toHaveBeenCalledWith("/portal/appointments")
  )
})

it("explains a wrong code without leaving the page", async () => {
  api.verifyMfa.mockRejectedValueOnce(
    new ApiError({
      status: 401,
      detail: "The verification code is not correct.",
    })
  )
  const view = render(<MfaChallengeForm />)
  fireEvent.change(view.getByLabelText(/^Verification code$/), {
    target: { value: "000000" },
  })
  fireEvent.click(view.getByRole("button", { name: "Verify and sign in" }))

  await view.findByText("The verification code is not correct.")
  expect(assign).not.toHaveBeenCalled()
})

it("enrols an authenticator, shows the recovery codes once and can turn it off", async () => {
  api.mfaStatus.mockResolvedValue({
    enabled: false,
    confirmedAt: null,
    recoveryCodesRemaining: 0,
  })
  api.mfaSetup.mockResolvedValue({
    secret: "ABCDEFGHIJKLMNOPQRSTUVWXYZ234567",
    otpauthUri: "otpauth://totp/SwasthoLink:mfa@example.test?secret=ABCDEF",
  })
  api.mfaConfirm.mockResolvedValue({
    confirmedAt: "2026-12-20T10:00:00Z",
    recoveryCodes: ["AAAA-1111", "BBBB-2222"],
  })
  api.mfaDisable.mockResolvedValue({ status: "ok" })
  const view = render(<AuthenticatorSettings />)

  fireEvent.click(await view.findByRole("button", { name: "Start setup" }))
  await view.findByText("ABCDEFGHIJKLMNOPQRSTUVWXYZ234567")
  fireEvent.change(view.getByLabelText(/^Code from your app$/), {
    target: { value: "123456" },
  })
  fireEvent.click(view.getByRole("button", { name: "Confirm and turn on" }))

  await view.findByText("AAAA-1111")
  expect(api.mfaConfirm).toHaveBeenCalledWith("123456")
  expect(view.getByText("BBBB-2222")).toBeTruthy()
  expect(api.mfaStatus.mock.calls.length).toBeGreaterThanOrEqual(2)

  api.mfaStatus.mockResolvedValue({
    enabled: true,
    confirmedAt: "2026-12-20T10:00:00Z",
    recoveryCodesRemaining: 8,
  })
  view.unmount()
  const enabled = render(<AuthenticatorSettings />)
  fireEvent.change(await enabled.findByLabelText(/^Verification code$/), {
    target: { value: "654321" },
  })
  fireEvent.click(
    enabled.getByRole("button", { name: "Turn off two-step verification" })
  )
  await waitFor(() => expect(api.mfaDisable).toHaveBeenCalledWith("654321"))
  await enabled.findByText("Two-step verification is off.")
})

it("shows status and lets an enabled account replace its backup codes", async () => {
  api.mfaStatus.mockResolvedValue({
    enabled: true,
    confirmedAt: "2026-12-20T10:00:00Z",
    recoveryCodesRemaining: 8,
  })
  api.mfaRecoveryCodes.mockResolvedValue({
    recoveryCodes: ["CCCC-3333", "DDDD-4444"],
  })

  const overview = render(<MfaSettings />)
  await overview.findByText(
    /Signing in asks for a code from your authenticator app/
  )
  overview.unmount()

  const backup = render(<BackupCodesSettings />)
  await backup.findByText("8 backup codes remaining")
  fireEvent.change(backup.getByLabelText(/^Verification code$/), {
    target: { value: "123456" },
  })
  fireEvent.click(
    backup.getByRole("button", { name: "Generate new backup codes" })
  )
  await backup.findByText("CCCC-3333")
  expect(api.mfaRecoveryCodes).toHaveBeenCalledWith("123456")
  backup.unmount()

  const recovery = render(<RecoveryOptions />)
  await recovery.findByText(/8 backup codes remaining/)
  expect(
    recovery.getByRole("link", { name: "Manage backup codes" })
  ).toBeTruthy()
})

it("says backup codes need two-step verification when it is off", async () => {
  api.mfaStatus.mockResolvedValue({
    enabled: false,
    confirmedAt: null,
    recoveryCodesRemaining: 0,
  })
  const view = render(<BackupCodesSettings />)
  await view.findByText("Backup codes come with two-step verification")
  const link = view.getByRole("link", { name: "Set up authenticator" })
  expect(link.getAttribute("href")).toBe("/account/security/authenticator")
})
