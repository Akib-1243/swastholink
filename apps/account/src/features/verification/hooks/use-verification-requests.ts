import { useQuery } from "@tanstack/react-query"
import { getVerificationRequests } from "../api/get-verification-requests"

export function useVerificationRequests() {
  return useQuery({
    queryKey: ["verification-requests"],
    queryFn: getVerificationRequests,
  })
}
