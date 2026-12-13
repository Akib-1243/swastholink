import "server-only"
import type { AuthSession } from "@swastholink/contracts"

/**
 * Fail-closed server session resolver.
 * Returns null until the Laravel authentication/session endpoint contract is enabled.
 */
export async function getSession(): Promise<AuthSession | null> {
  return null
}
