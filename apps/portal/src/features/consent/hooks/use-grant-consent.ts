import { useMutation } from "@tanstack/react-query"
import { grantConsent } from "../api/consent-actions"

export function useGrantConsent() {
  return useMutation({
    mutationFn: grantConsent,
  })
}
