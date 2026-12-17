import { useMutation } from "@tanstack/react-query"
import { revokeConsent } from "../api/consent-actions"

export function useRevokeConsent() {
  return useMutation({
    mutationFn: (consentId: string) => revokeConsent(consentId),
  })
}
