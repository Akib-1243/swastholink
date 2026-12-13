import type { AuthSession } from "@swastholink/contracts"
import { hasCapability } from "./has-capability"

/**
 * Display-only UI capability evaluation.
 * Never use as a security or backend authorization boundary; fail closed by default.
 */
export function can(
  session: AuthSession | null | undefined,
  workspaceId: string,
  capability: string,
  nowMs = Date.now()
): boolean {
  if (
    !session ||
    workspaceId.trim().length === 0 ||
    capability.trim().length === 0
  ) {
    return false
  }

  const expiresAtMs = Date.parse(session.expiresAt)
  if (Number.isNaN(expiresAtMs) || expiresAtMs <= nowMs) {
    return false
  }

  if (session.identity.status !== "active") {
    return false
  }

  const membership = session.memberships.find(
    (entry) =>
      entry.status === "active" && entry.workspace.workspaceId === workspaceId
  )
  if (!membership) {
    return false
  }

  return (
    hasCapability(membership.capabilities, capability) ||
    hasCapability(session.capabilities, capability)
  )
}
