import { apiClient } from "@/lib/api/client"

export function getMfaStatus() {
  return apiClient.platform.auth.mfaStatus()
}

export function beginMfaSetup() {
  return apiClient.platform.auth.mfaSetup()
}

export function confirmMfa(code: string) {
  return apiClient.platform.auth.mfaConfirm(code)
}

export function disableMfa(code: string) {
  return apiClient.platform.auth.mfaDisable(code)
}

export function regenerateMfaRecoveryCodes(code: string) {
  return apiClient.platform.auth.mfaRecoveryCodes(code)
}

export function verifyMfaSignIn(code: string) {
  return apiClient.platform.auth.verifyMfa(code)
}

export function confirmPassword(password: string) {
  return apiClient.platform.auth.confirmPassword(password)
}
