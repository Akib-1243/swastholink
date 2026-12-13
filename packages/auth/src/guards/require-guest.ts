import type { AuthSession } from "@swastholink/contracts"
import { GuestRequiredError } from "../errors"
import { isValidSession } from "../session/session"

export function requireGuestSession(
  session: AuthSession | null | undefined,
  nowMs = Date.now()
): void {
  if (isValidSession(session, nowMs)) {
    throw new GuestRequiredError()
  }
}
