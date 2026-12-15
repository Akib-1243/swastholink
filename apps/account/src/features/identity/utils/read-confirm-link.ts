import type { ConfirmLink } from "../types/confirm-link"

/** Reads the link from a URL fragment. A fragment naming both kinds is not valid. */
export function readConfirmLink(hash: string): ConfirmLink | null {
  const fragment = new URLSearchParams(hash.replace(/^#/, ""))
  const invitation = fragment.get("invitation")
  const email = fragment.get("email")
  if (invitation && !email) return { kind: "invitation", token: invitation }
  if (email && !invitation) return { kind: "email", token: email }
  return null
}
