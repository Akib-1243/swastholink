import { useQuery } from "@tanstack/react-query"
import { getLoginHistory, getSecurityActivity } from "../api/get-activity"

/** Paginated recent security events for the signed-in account. */
export function useSecurityActivity(page: number) {
  return useQuery({
    queryKey: ["security-activity", page],
    queryFn: () => getSecurityActivity(page),
  })
}

/** Paginated sign-in history for the signed-in account. */
export function useLoginHistory(page: number) {
  return useQuery({
    queryKey: ["login-history", page],
    queryFn: () => getLoginHistory(page),
  })
}
