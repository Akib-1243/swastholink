import { ApiError } from "@swastholink/api-client"
import type { OffsetPage } from "@swastholink/contracts"
import { useEffect, useState } from "react"
import { confirmPassword } from "@/lib/api/confirm-password"

/**
 * A paged admin directory. Losing access clears the rows, and confirming the
 * password loads them again. `loadPage` must be a stable function.
 */
export function useDirectory<T>(
  loadPage: (page: number) => Promise<OffsetPage<T>>
) {
  const [page, setPage] = useState<OffsetPage<T> | null>(null)
  const [error, setError] = useState<string | null>(null)
  const [notice, setNotice] = useState<string | null>(null)
  const [busy, setBusy] = useState(true)

  useEffect(() => {
    let active = true
    loadPage(1)
      .then((result) => {
        if (active) setPage(result)
      })
      .catch((err: unknown) => {
        if (active)
          setError(
            err instanceof ApiError && err.status === 403
              ? "Confirm your password to refresh access."
              : "The directory could not be loaded. Try again."
          )
      })
      .finally(() => {
        if (active) setBusy(false)
      })
    return () => {
      active = false
    }
  }, [loadPage])

  async function run(operation: () => Promise<void>) {
    setBusy(true)
    setError(null)
    setNotice(null)
    try {
      await operation()
    } catch (err) {
      if (err instanceof ApiError && (err.status === 401 || err.status === 403))
        setPage(null)
      setError(
        err instanceof ApiError
          ? err.message
          : "The action could not be completed."
      )
    } finally {
      setBusy(false)
    }
  }

  async function load(number: number) {
    setPage(await loadPage(number))
  }

  return {
    page,
    error,
    notice,
    busy,
    goToPage: (number: number) => void run(() => load(number)),
    unlock: (password: string) =>
      void run(async () => {
        await confirmPassword(password)
        await load(1)
      }),
    update: (action: () => Promise<unknown>, message: string) =>
      void run(async () => {
        await action()
        setNotice(message)
        await load(page?.meta.page ?? 1)
      }),
  }
}

export type Directory<T> = ReturnType<typeof useDirectory<T>>
