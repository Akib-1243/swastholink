import type { AuthSession, WorkspaceMembership } from "@swastholink/contracts"
import { isActiveIdentity } from "../identity/identity"
import { isSessionExpired } from "./expiration"

export function isValidSession(
  session: AuthSession | null | undefined,
  nowMs = Date.now()
): session is AuthSession {
  if (!session) {
    return false
  }
  if (!session.sessionId || session.sessionId.trim().length === 0) {
    return false
  }
  if (!isActiveIdentity(session.identity)) {
    return false
  }
  return !isSessionExpired(session, nowMs)
}

export function findWorkspaceMembership(
  session: AuthSession | null | undefined,
  workspaceId: string
): WorkspaceMembership | null {
  if (!isValidSession(session) || workspaceId.trim().length === 0) {
    return null
  }
  return (
    session.memberships.find(
      (membership) =>
        membership.status === "active" &&
        membership.workspace.workspaceId === workspaceId
    ) ?? null
  )
}
