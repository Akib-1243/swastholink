import type {
  AccountVerificationRequest,
  OffsetPage,
} from "@swastholink/contracts"
import { useCallback, useEffect, useState } from "react"
import { getVerificationRequests } from "../api/get-verification-requests"
import type {
  ReviewStatus,
  VerificationSubject,
} from "../types/verification-review"

/** One server page of requests. `reload` can also move to another page. */
export function useVerificationRequests(
  subjectType: VerificationSubject,
  status?: ReviewStatus
) {
  const [pageNumber, setPageNumber] = useState(1)
  const [result, setResult] =
    useState<OffsetPage<AccountVerificationRequest> | null>(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)
  const [reloadKey, setReloadKey] = useState(0)

  const reload = useCallback((page?: number) => {
    setLoading(true)
    setError(null)
    if (page !== undefined) setPageNumber(page)
    setReloadKey((key) => key + 1)
  }, [])

  useEffect(() => {
    let active = true
    getVerificationRequests(pageNumber, subjectType, status)
      .then((page) => {
        if (!active) return
        // Deciding the last request on a page leaves it empty.
        if (page.data.length === 0 && pageNumber > 1) setPageNumber(1)
        else setResult(page)
      })
      .catch(() => {
        if (active) setError("Could not load verification queue.")
      })
      .finally(() => {
        if (active) setLoading(false)
      })
    return () => {
      active = false
    }
  }, [reloadKey, subjectType, status, pageNumber])

  return { result, loading, error, reload }
}
