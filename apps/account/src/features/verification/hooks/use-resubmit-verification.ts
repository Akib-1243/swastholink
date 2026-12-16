import type { AccountVerificationRequest } from "@swastholink/contracts"
import { useSubmit } from "@/hooks/use-submit"
import { resubmitVerification } from "../api/resubmit-verification"
import type { CredentialInput } from "../types/credential"

export function useResubmitVerification(request: AccountVerificationRequest) {
  return useSubmit(
    (credential: CredentialInput | undefined) =>
      resubmitVerification(request, credential),
    { fallback: "Could not submit the request. Try again.", navigates: true }
  )
}
