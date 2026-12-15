import { apiClient } from "@/lib/api/client"
import type {
  ResetPasswordInput,
  UpdatePasswordInput,
} from "../types/credentials"

export function requestPasswordReset(email: string) {
  return apiClient.platform.auth.forgotPassword(email)
}

export function resetPassword(input: ResetPasswordInput) {
  return apiClient.platform.auth.resetPassword(input)
}

export function updatePassword(input: UpdatePasswordInput) {
  return apiClient.platform.auth.updatePassword(input)
}
