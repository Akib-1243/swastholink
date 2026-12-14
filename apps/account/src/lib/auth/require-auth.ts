import "server-only"
import { redirect } from "next/navigation"
import type { AuthSession } from "@swastholink/contracts"
import { accountPath, routes } from "@/lib/routes"
import { getSession } from "./session"

export async function requireAuth(returnTo?: string): Promise<AuthSession> {
  const session = await getSession()
  if (!session) {
    const target = returnTo
      ? `${routes.auth.login}?returnTo=${encodeURIComponent(accountPath(returnTo))}`
      : routes.auth.login
    redirect(target)
  }
  return session
}
