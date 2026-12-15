import { apiClient } from "@/lib/api/client"
import type { VerifyEmailInput } from "../types/credentials"

export function verifyEmail(input: VerifyEmailInput) {
  return apiClient.platform.auth.verifyEmail(input)
}

export function resendEmailVerification() {
  return apiClient.platform.auth.resendEmailVerification()
}
