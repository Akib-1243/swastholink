import type { AuthSession, WorkspaceMembership } from "@swastholink/contracts"
import { WorkspaceAccessError } from "../errors"
import { findWorkspaceMembership } from "../session/session"
import { requireAuthSession } from "./require-auth"

export function requireWorkspaceAccess(
  session: AuthSession | null | undefined,
  workspaceId: string,
  nowMs = Date.now()
): WorkspaceMembership {
  const validSession = requireAuthSession(session, nowMs)
  const membership = findWorkspaceMembership(validSession, workspaceId)
  if (!membership) {
    throw new WorkspaceAccessError()
  }
  return membership
}
