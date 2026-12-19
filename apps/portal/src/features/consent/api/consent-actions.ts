import type { ConsentDetails } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"
import type { ConsentGrantInput } from "../types/consent"

/** The patient gives consent on their own record. */
export function grantConsent(
  input: ConsentGrantInput
): Promise<ConsentDetails> {
  return apiClient.privacy.consent.grant({
    ...input,
    confirmed: true,
  })
}

/** The patient withdraws a consent they gave. */
export function revokeConsent(consentId: string): Promise<ConsentDetails> {
  return apiClient.privacy.consent.revoke(consentId)
}

/** The patient refuses a request made by a provider. */
export function denyConsent(consentId: string): Promise<ConsentDetails> {
  return apiClient.privacy.consent.deny(consentId)
}
