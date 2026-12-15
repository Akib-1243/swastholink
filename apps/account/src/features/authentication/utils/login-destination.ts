import { accountPath, routes } from "@/lib/routes"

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
