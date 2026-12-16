import { useSubmit } from "@/hooks/use-submit"
import {
  requestPasswordReset,
  resetPassword,
  updatePassword,
} from "../api/password"

export function useRequestPasswordReset() {
  return useSubmit(requestPasswordReset, {
    fallback: "Unable to process recovery request. Please try again.",
  })
}

export function useResetPassword() {
  return useSubmit(resetPassword, {
    fallback: "The reset link is invalid or expired. Request a new one.",
  })
}

export function useUpdatePassword() {
  return useSubmit(updatePassword, {
    fallback: "Unable to update password right now.",
  })
}
