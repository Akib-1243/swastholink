import "server-only"
import { createServerApiClient } from "@/lib/api/server"

/**
 * The signed-in user's own patient ID, or null without an active profile.
 * Never use `GET /patients` for this: it also lists people who share records with the user.
 */
export async function getOwnPatientId(): Promise<string | null> {
  const client = await createServerApiClient()
  const participations = await client.platform.identity.participations()
  return (
    participations.find(
      ({ kind, status }) => kind === "patient" && status === "active"
    )?.id ?? null
  )
}
