import { ApiError } from "../errors/api-error"
import type { Transport } from "./fetch"

export interface CsrfHelper {
  fetchToken(): Promise<string>
  clear(): void
  setToken(token: string): void
  withCsrf<T>(execute: (csrfToken: string) => Promise<T>): Promise<T>
}

export function createCsrfHelper(transport: Transport): CsrfHelper {
  let cachedToken: string | null = null

  let pending: Promise<string> | null = null

  function fetchToken(): Promise<string> {
    pending ??= transport
      .get<{ token: unknown }>("/api/v1/auth/csrf")
      .then(({ token }) => {
        if (typeof token !== "string" || !token.trim()) {
          throw new ApiError({
            status: 200,
            code: "INVALID_RESPONSE",
            message: "Invalid CSRF response",
          })
        }
        cachedToken = token
        return token
      })
      .finally(() => {
        pending = null
      })
    return pending
  }

  return {
    fetchToken,
    clear() {
      cachedToken = null
    },
    setToken(token: string) {
      cachedToken = token
    },
    async withCsrf<T>(execute: (csrfToken: string) => Promise<T>): Promise<T> {
      const token = cachedToken ?? (await fetchToken())
      try {
        return await execute(token)
      } catch (error) {
        if (error instanceof ApiError && error.status === 419) {
          // The next explicit action refreshes the token. Never replay a mutation.
          if (token === cachedToken) cachedToken = null
        }
        throw error
      }
    },
  }
}
