import type { AuthSession } from "@swastholink/contracts"

export function isSessionExpired(
  session: Pick<AuthSession, "expiresAt">,
  nowMs = Date.now()
): boolean {
  const expiresAtMs = Date.parse(session.expiresAt)
  if (Number.isNaN(expiresAtMs)) {
    return true
  }
  return expiresAtMs <= nowMs
}

export function getRemainingSessionMs(
  session: Pick<AuthSession, "expiresAt">,
  nowMs = Date.now()
): number {
  const expiresAtMs = Date.parse(session.expiresAt)
  if (Number.isNaN(expiresAtMs)) {
    return 0
  }
  return Math.max(0, expiresAtMs - nowMs)
}
