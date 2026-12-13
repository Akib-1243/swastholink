import type { IdentitySummary } from "@swastholink/contracts"

export function isActiveIdentity(
  identity: IdentitySummary | null | undefined
): identity is IdentitySummary {
  return Boolean(identity && identity.status === "active")
}

export function isEmailVerified(
  identity: IdentitySummary | null | undefined
): boolean {
  return Boolean(
    identity &&
    typeof identity.emailVerifiedAt === "string" &&
    identity.emailVerifiedAt.length > 0
  )
}
