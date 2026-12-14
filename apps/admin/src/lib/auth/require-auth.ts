import "server-only"
import { buildLoginRedirectUrl } from "@swastholink/auth"
import type { AuthSession } from "@swastholink/contracts"
import { canPlatform } from "@swastholink/permissions"
import { notFound, redirect } from "next/navigation"
import { siteConfig } from "@/config/site"
import { getSession } from "./session"

export async function requireAuth(
  returnPath = "/dashboard"
): Promise<AuthSession> {
  const session = await getSession()
  if (!session) {
    redirect(
      buildLoginRedirectUrl({
        accountOrigin: siteConfig.accountUrl,
        allowedReturnOrigins: [siteConfig.adminUrl],
        returnTo: `${siteConfig.adminUrl}${returnPath}`,
      })
    )
  }
  return session
}

export async function requireAdminAccess(
  returnPath = "/dashboard"
): Promise<AuthSession> {
  const session = await requireAuth(returnPath)
  if (!canPlatform(session, "admin.enter")) {
    notFound()
  }
  return session
}
