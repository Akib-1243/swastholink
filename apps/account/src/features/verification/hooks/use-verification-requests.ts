import { useResource } from "@/hooks/use-resource"
import { getVerificationRequests } from "../api/get-verification-requests"

export function useVerificationRequests() {
  return useResource(
    getVerificationRequests,
    "Could not load verification requests."
  )
}
