import { useCallback } from "react"
import { useDirectory } from "@/hooks/use-directory"
import { getAccountActivity } from "../api/get-account-activity"

export function useAccountActivity(accountId: string) {
  const loadPage = useCallback(
    (page: number) => getAccountActivity(accountId, page),
    [accountId]
  )
  return useDirectory(loadPage)
}
