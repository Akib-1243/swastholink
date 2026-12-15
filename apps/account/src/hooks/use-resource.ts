import { useCallback, useEffect, useState } from "react"

/**
 * Loads data once and again on `reload`. `load` must be a stable function,
 * such as one exported from a feature's `api/` folder.
 */
export function useResource<T>(load: () => Promise<T>, errorMessage: string) {
  const [data, setData] = useState<T | null>(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)
  const [reloadKey, setReloadKey] = useState(0)

  const reload = useCallback(() => {
    setLoading(true)
    setError(null)
    setReloadKey((key) => key + 1)
  }, [])

  useEffect(() => {
    let active = true
    load()
      .then((result) => {
        if (active) setData(result)
      })
      .catch(() => {
        if (active) setError(errorMessage)
      })
      .finally(() => {
        if (active) setLoading(false)
      })
    return () => {
      active = false
    }
  }, [load, errorMessage, reloadKey])

  return { data, loading, error, reload }
}
