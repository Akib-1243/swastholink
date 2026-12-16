import type { ApiError } from "@swastholink/api-client"
import { useSubmit } from "@/hooks/use-submit"
import { login, register } from "../api/account-access"

function describeLoginError(error: ApiError) {
  if (error.status === 401) return "Invalid email or password."
  if (error.status === 429)
    return "Too many sign-in attempts. Please wait a moment and try again."
  return error.message
}

export function useLogin() {
  return useSubmit(login, {
    fallback: "Unable to sign in right now. Please try again.",
    describe: describeLoginError,
    navigates: true,
  })
}

export function useRegister() {
  return useSubmit(register, {
    fallback: "Unable to create your account. Please try again.",
    navigates: true,
  })
}
