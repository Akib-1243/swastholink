import { ApiError } from "@swastholink/api-client"
import { useMutation } from "@tanstack/react-query"
import { useSubmit } from "@/hooks/use-submit"
import { login, register } from "../api/account-access"
import type { LoginInput } from "../types/credentials"

function describeLoginError(error: ApiError) {
  if (error.status === 401) return "Invalid email or password."
  if (error.status === 429)
    return "Too many sign-in attempts. Please wait a moment and try again."
  return error.message
}

/** Sign-in answers either a session or the two-step verification challenge to complete on `/mfa`. */
export function useLogin() {
  const { mutateAsync, isPending, isSuccess, error } = useMutation({
    mutationFn: login,
  })
  const apiError = error instanceof ApiError ? error : null

  return {
    pending: isPending || isSuccess,
    error: apiError
      ? describeLoginError(apiError)
      : error
        ? "Unable to sign in right now. Please try again."
        : null,
    fieldErrors: apiError?.fieldErrors ?? {},
    submit: async (input: LoginInput) => {
      try {
        return await mutateAsync(input)
      } catch {
        return null
      }
    },
  }
}

export function useRegister() {
  return useSubmit(register, {
    fallback: "Unable to create your account. Please try again.",
    navigates: true,
  })
}
