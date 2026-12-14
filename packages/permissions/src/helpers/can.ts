import type { AuthSession } from "@swastholink/contracts"
import { hasCapability } from "./has-capability"

function isSessionUsable(
  session: AuthSession | null | undefined,
  nowMs: number
): session is AuthSession {
  if (!session || session.identity.status !== "active") {
    return false
  }
  const expiresAtMs = Date.parse(session.expiresAt)
  return !Number.isNaN(expiresAtMs) && expiresAtMs > nowMs
}

/**
 * Display-only UI capability evaluation for a workspace.
 * Never use as a security or backend authorization boundary; fail closed by default.
 */
export function can(
  session: AuthSession | null | undefined,
  workspaceId: string,
  capability: string,
  nowMs = Date.now()
): boolean {
  if (
    !isSessionUsable(session, nowMs) ||
    workspaceId.trim().length === 0 ||
    capability.trim().length === 0
  ) {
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

/**
 * Display-only platform-scoped capability evaluation (no workspace required).
 */
export function canPlatform(
  session: AuthSession | null | undefined,
  capability: string,
  nowMs = Date.now()
): boolean {
  if (!isSessionUsable(session, nowMs) || capability.trim().length === 0) {
    return false
  }

  return hasCapability(session.capabilities, capability)
}

/**
 * Display-only check whether the user has an active membership in a workspace.
 */
export function canAccessWorkspace(
  session: AuthSession | null | undefined,
  workspaceId: string,
  nowMs = Date.now()
): boolean {
  if (!isSessionUsable(session, nowMs) || workspaceId.trim().length === 0) {
    return false
  }

  return session.memberships.some(
    (entry) =>
      entry.status === "active" && entry.workspace.workspaceId === workspaceId
  )
}
