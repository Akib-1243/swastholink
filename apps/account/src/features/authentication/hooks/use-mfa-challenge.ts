import { ApiError } from "@swastholink/api-client"
import { useMutation } from "@tanstack/react-query"
import { verifyMfaSignIn } from "../api/mfa"

/** Completes a sign-in that stopped at the two-step verification challenge. */
export function useMfaChallenge() {
  const mutation = useMutation({ mutationFn: verifyMfaSignIn })
  const apiError = mutation.error instanceof ApiError ? mutation.error : null
  const fieldErrors = apiError?.fieldErrors ?? {}
  let error: string | null = null
  if (apiError) {
    error =
      apiError.status === 401
        ? apiError.message
        : apiError.status === 429
          ? "Too many verification attempts. Please wait a moment and try again."
          : (Object.values(fieldErrors).flat()[0] ?? apiError.message)
  } else if (mutation.error) {
    error = "Unable to verify the code right now. Please try again."
  }

  return {
    pending: mutation.isPending || mutation.isSuccess,
    error,
    fieldErrors,
    submit: async (code: string) => {
      try {
        return await mutation.mutateAsync(code.trim())
      } catch {
        return null
      }
    },
  }
}
