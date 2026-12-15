import type { AccountVerificationRequest } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"
import type { CredentialInput } from "../types/credential"

/** An unchanged credential is reviewed again rather than stored twice. */
export function resubmitVerification(
  request: AccountVerificationRequest,
  credential?: CredentialInput
) {
  const previous = request.credential
  const changed =
    credential !== undefined &&
    (credential.issuer !== previous?.issuer ||
      credential.credentialType !== previous?.credentialType ||
      credential.identifier !== previous?.identifier)
  return apiClient.platform.verification.submit(
    request.subjectType,
    request.subjectId,
    changed ? credential : undefined
  )
}
