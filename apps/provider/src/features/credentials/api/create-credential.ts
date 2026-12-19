import type { CredentialType } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

export function createCredential(input: {
  issuer: string
  credentialType: CredentialType
  identifier: string
  expiresOn?: string
}) {
  return apiClient.healthcareNetwork.credentials.create(input)
}
