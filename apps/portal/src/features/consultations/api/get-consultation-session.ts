import "server-only"
import type { OffsetPage, TelehealthSession } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"

export type SessionResult =
  | { readonly status: "ok"; readonly session: TelehealthSession | null }
  | { readonly status: "error" }

/** The video session of one consultation, if the clinician has set one up. */
export async function getConsultationSession(
  consultationId: string
): Promise<SessionResult> {
  try {
    const client = await createServerApiClient()
    const page = await client.careDelivery.telehealth.list<
      OffsetPage<TelehealthSession>
    >({ perPage: 50 })
    const session =
      page.data.find((row) => row.consultationId === consultationId) ?? null
    return { status: "ok", session }
  } catch {
    return { status: "error" }
  }
}
