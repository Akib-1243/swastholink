import type { IdentitySummary, ParticipationType } from "@swastholink/contracts"

export function hasParticipation(
  identity: IdentitySummary | null | undefined,
  type: ParticipationType,
  requireVerified = false
): boolean {
  if (!identity) {
    return false
  }
  return identity.participations.some(
    (entry) => entry.type === type && (!requireVerified || entry.verified)
  )
}
