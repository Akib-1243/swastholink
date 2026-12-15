import { apiClient } from "@/lib/api/client"
import type { LoginInput, RegisterInput } from "../types/credentials"

export function login(input: LoginInput) {
  return apiClient.platform.auth.login(input)
}

export function register(input: RegisterInput) {
  return apiClient.platform.auth.register(input)
}
