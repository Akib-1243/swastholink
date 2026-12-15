import { ApiError } from "@swastholink/api-client"
import { useState } from "react"

export type FieldErrors = Readonly<Record<string, readonly string[]>>

interface SubmitOptions {
  /** Shown when the failure did not come from the API. */
  readonly fallback: string
  /** Replaces the API's own message. */
  readonly describe?: (error: ApiError) => string
  /** Keeps the form busy after success because the page is about to change. */
  readonly navigates?: boolean
}

/** Pending and error state for a form. `submit` resolves to whether it succeeded. */
export function useSubmit({ fallback, describe, navigates }: SubmitOptions) {
  const [pending, setPending] = useState(false)
  const [error, setError] = useState<string | null>(null)
  const [fieldErrors, setFieldErrors] = useState<FieldErrors>({})

  async function submit(action: () => Promise<unknown>): Promise<boolean> {
    setPending(true)
    setError(null)
    setFieldErrors({})
    try {
      await action()
      if (!navigates) setPending(false)
      return true
    } catch (err) {
      if (err instanceof ApiError) {
        if (err.fieldErrors) setFieldErrors(err.fieldErrors)
        setError(describe ? describe(err) : err.message)
      } else {
        setError(fallback)
      }
      setPending(false)
      return false
    }
  }

  return { pending, error, fieldErrors, submit }
}
