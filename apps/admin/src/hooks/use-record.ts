import { ApiError } from "@swastholink/api-client"
import { useEffect, useState } from "react"
import { confirmPassword } from "@/lib/api/confirm-password"

/** Why there is no data: the password is needed, the record is missing, or loading failed. */
type Problem = "locked" | "missing" | "failed"

function problemOf(err: unknown): Problem {
  const status = err instanceof ApiError ? err.status : null
  if (status === 401 || status === 403) return "locked"
  return status === 404 ? "missing" : "failed"
}

const loadErrors: Record<Problem, string> = {
  locked: "Confirm your password to refresh access.",
  missing: "This record was not found.",
  failed: "The record could not be loaded. Try again.",
}

/**
 * One admin record; the single-item form of `useDirectory`. Losing access
 * clears the data, and confirming the password loads it again. `load` must be
 * a stable function.
 */
export function useRecord<T>(load: () => Promise<T>) {
  const [data, setData] = useState<T | null>(null)
  const [problem, setProblem] = useState<Problem | null>(null)
  const [error, setError] = useState<string | null>(null)
  const [notice, setNotice] = useState<string | null>(null)
  const [busy, setBusy] = useState(true)

  useEffect(() => {
    let active = true
    load()
      .then((result) => {
        if (active) setData(result)
      })
      .catch((err: unknown) => {
        if (!active) return
        setProblem(problemOf(err))
        setError(loadErrors[problemOf(err)])
      })
      .finally(() => {
        if (active) setBusy(false)
      })
    return () => {
      active = false
    }
  }, [load])

  async function refresh() {
    try {
      setData(await load())
      setProblem(null)
    } catch (err) {
      setData(null)
      setProblem(problemOf(err))
      setError(loadErrors[problemOf(err)])
    }
  }

  /** Runs a change, then loads the record again. */
  async function run(action: () => Promise<unknown>, message?: string) {
    setBusy(true)
    setError(null)
    setNotice(null)
    try {
      await action()
      if (message) setNotice(message)
      await refresh()
    } catch (err) {
      if (problemOf(err) === "locked") {
        setData(null)
        setProblem("locked")
      }
      setError(
        err instanceof ApiError
          ? err.message
          : "The action could not be completed."
      )
    } finally {
      setBusy(false)
    }
  }

  return {
    data,
    problem,
    error,
    notice,
    busy,
    reload: () => void run(() => Promise.resolve()),
    unlock: (password: string) => void run(() => confirmPassword(password)),
    update: (action: () => Promise<unknown>, message: string) =>
      void run(action, message),
  }
}

export type AdminRecord<T> = ReturnType<typeof useRecord<T>>
