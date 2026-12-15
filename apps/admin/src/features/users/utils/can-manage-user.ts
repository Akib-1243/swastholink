import type { AccountIdentity } from "@swastholink/contracts"

/** Hides actions the API would refuse: on yourself, or on a closed account. */
export function canManageUser(user: AccountIdentity, actorId: string) {
  return user.id !== actorId && user.status !== "closed"
}
