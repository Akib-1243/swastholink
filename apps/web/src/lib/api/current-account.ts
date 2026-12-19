import { ApiError } from "@swastholink/api-client"
import type { AccountSessionResponse } from "@swastholink/contracts"
import { apiClient } from "./client"

/** The signed-in account, or null for a visitor. Laravel decides which. */
export async function getCurrentAccount(): Promise<AccountSessionResponse | null> {
  try {
    return await apiClient.platform.auth.session()
  } catch (error) {
    if (
      error instanceof ApiError &&
      (error.status === 401 || error.status === 403)
    ) {
      return null
    }
    throw error
  }
}

export async function signOut(): Promise<void> {
  try {
    await apiClient.platform.auth.logout()
  } catch (error) {
    // An already-ended session is the outcome sign-out asked for.
    if (!(error instanceof ApiError && error.status === 401)) throw error
  }
}
