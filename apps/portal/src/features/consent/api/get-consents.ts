import "server-only"
import type {
  Consent,
  ConsentDetails,
  OffsetPage,
} from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { CONSENTS_PER_PAGE } from "../utils/consent-display"

export type ConsentListResult =
  | { readonly status: "ok"; readonly result: OffsetPage<Consent> }
  | { readonly status: "error" }

/** The signed-in patient's own consents, newest first. */
export async function getConsents(params: {
  page: number
  status?: string
}): Promise<ConsentListResult> {
  try {
    const patientId = await getOwnPatientId()
    if (patientId === null) {
      return { status: "error" }
    }

    const client = await createServerApiClient()
    const result = await client.privacy.consent.list({
      patientId,
      page: params.page,
      perPage: CONSENTS_PER_PAGE,
      status: params.status as never,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}

export type ConsentDetailResult =
  | { readonly status: "ok"; readonly result: ConsentDetails }
  | { readonly status: "not_found" }
  | { readonly status: "error" }

export async function getConsent(
  consentId: string
): Promise<ConsentDetailResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.privacy.consent.getById(consentId)
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
