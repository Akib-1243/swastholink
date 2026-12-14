import "server-only"
import type { IdentitySummary } from "@swastholink/contracts"
import { getSession, type GetSessionOptions } from "./get-session"

export async function getIdentity(
  options: GetSessionOptions = {}
): Promise<IdentitySummary | null> {
  const session = await getSession(options)
  return session?.identity ?? null
}
