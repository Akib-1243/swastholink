import { useEffect, useState } from "react"
import { providerRequests } from "../api/provider-requests"
function message(error: unknown) {
  const e = error as { status?: number; fieldErrors?: Record<string, string[]> }
  switch (e?.status) {
    case 401:
    case 419:
      return "Your session expired. Sign in again."
    case 403:
      return "Access denied. Check workspace permissions and patient consent."
    case 404:
      return "This record is unavailable."
    case 409:
      return "The record changed or conflicts with an existing entry. Refresh before retrying."
    case 422:
      return (
        Object.values(e.fieldErrors ?? {})
          .flat()
          .join(" ") || "Check the required fields and dates."
      )
    case 423:
      return "Confirm your password in Account and try again."
    case 429:
      return "Too many requests. Please wait before retrying."
    default:
      return "Request failed. Refresh to check the latest data."
  }
}

export function useProviderRead<T>(
  path: string,
  query: Record<string, string | number | undefined>
) {
  const [revision, setRevision] = useState(0)
  const [saved, setSaved] = useState(false)
  const key = JSON.stringify(query)
  const request = path + key + revision
  const [result, setResult] = useState<
    { request: string; data: T } | { request: string; error: string }
  >()
  const refresh = () => {
    setSaved(true)
    setRevision((n) => n + 1)
  }
  useEffect(() => {
    const controller = new AbortController()
    providerRequests
      .get<T>("/api/v1/" + path, {
        query: JSON.parse(key),
        signal: controller.signal,
      })
      .then((data) => {
        if (!controller.signal.aborted) setResult({ request, data })
      })
      .catch((error) => {
        if (!controller.signal.aborted)
          setResult({ request, error: message(error) })
      })
    return () => controller.abort()
  }, [path, key, request])
  return {
    result,
    request,
    saved,
    refresh,
    retry: () => setRevision((n) => n + 1),
  }
}
export function useProviderSave() {
  const [pending, setPending] = useState(false)
  const [error, setError] = useState("")
  async function save(
    send: (request: typeof providerRequests.request) => Promise<void>
  ) {
    setPending(true)
    setError("")
    try {
      await send(providerRequests.request)
    } catch (e) {
      setError(message(e))
    } finally {
      setPending(false)
    }
  }
  return { pending, error, save }
}
