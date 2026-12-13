import type { AuthSession } from "@swastholink/contracts"
import { UnauthenticatedError } from "../errors"
import { isValidSession } from "../session/session"

export function requireAuthSession(
  session: AuthSession | null | undefined,
  nowMs = Date.now()
): AuthSession {
  if (!isValidSession(session, nowMs)) {
    throw new UnauthenticatedError()
  }
  return session
}
