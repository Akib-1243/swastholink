import "server-only"
import type { IdentitySummary } from "@swastholink/contracts"
import { getSession } from "./get-session"

export async function getIdentity(): Promise<IdentitySummary | null> {
  const session = await getSession()
  return session?.identity ?? null
}
