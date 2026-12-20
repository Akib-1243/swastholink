import { accountPath, routes } from "@/lib/routes"

/** Where a login that needs a second step goes, keeping the return path and fragment. */
export function mfaChallengeDestination(returnTo: string, hash: string) {
  const target = accountPath(routes.auth.mfa)
  return `${target}?${new URLSearchParams({ returnTo })}${hash}`
}

/** Keeps an emailed invitation or email-change token so Overview can complete it. */
export function loginDestination(hash: string, returnTo: string) {
  const fragment = new URLSearchParams(hash.replace(/^#/, ""))
  const invitation = fragment.get("invitation")
  const email = fragment.get("email")
  if (Boolean(invitation) === Boolean(email)) return returnTo
  const action = new URLSearchParams(
    invitation ? { invitation } : { email: email ?? "" }
  )
  return `${accountPath(routes.account.overview)}#${action}`
}
