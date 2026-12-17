import type {
  ClinicalRecordKind,
  ConsentAction,
  ConsentDetails,
  ConsentPurpose,
} from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

export type ConsentScopeInput = { action: ConsentAction } & (
  | { recordKind: ClinicalRecordKind; recordId?: never }
  | { recordId: string; recordKind?: never }
)

export type ConsentGrantInput = {
  readonly patientId: string
  readonly purpose: ConsentPurpose
  readonly validUntil: string
  readonly scopes: readonly ConsentScopeInput[]
  readonly recipientProfessionalId?: string
  readonly recipientWorkspaceId?: string
}

/** The patient gives consent on their own record. */
export function grantConsent(
  input: ConsentGrantInput
): Promise<ConsentDetails> {
  return apiClient.privacy.consent.grant({
    ...input,
    confirmed: true,
  } as never)
}

/** The patient withdraws a consent they gave. */
export function revokeConsent(consentId: string): Promise<ConsentDetails> {
  return apiClient.privacy.consent.revoke(consentId)
}

/** The patient refuses a request made by a provider. */
export function denyConsent(consentId: string): Promise<ConsentDetails> {
  return apiClient.privacy.consent.deny(consentId)
}
