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

  async function fetchToken(): Promise<string> {
    const res = await transport.get<{ token: string }>("/api/v1/auth/csrf")
    cachedToken = res.token
    return res.token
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
          await fetchToken().catch(() => {
            cachedToken = null
          })
        }
        throw error
      }
    },
  }
}
