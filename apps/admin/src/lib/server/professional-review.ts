import "server-only"
import type {
  AccountVerificationRequest,
  Professional,
} from "@swastholink/contracts"
import { ApiError } from "@swastholink/api-client"
import { createServerApiClient } from "@/lib/api/server"

export async function getProfessionalReview(
  professionalId: string,
  verificationRequestId?: string
) {
  const client = await createServerApiClient()
  let request: AccountVerificationRequest | null = null
  let profile: Professional | null = null

  if (verificationRequestId) {
    request = await client.platform.verification.getById(verificationRequestId)
    if (
      request.subjectType !== "professional" ||
      request.subjectId !== professionalId
    ) {
      throw new Error(
        "The verification request does not match this professional."
      )
    }
  }

  try {
    profile =
      await client.healthcareNetwork.professionals.getById(professionalId)
  } catch (error) {
    if (!(error instanceof ApiError) || error.status !== 404) throw error
  }

  return { profile, request }
}
