import "server-only"
import { buildLoginRedirectUrl } from "@swastholink/auth"
import type { AuthSession } from "@swastholink/contracts"
import { redirect } from "next/navigation"
import { siteConfig } from "@/config/site"
import { getSession } from "./session"

export async function requireAuth(returnPath = "/"): Promise<AuthSession> {
  const session = await getSession()
  if (!session) {
    redirect(
      buildLoginRedirectUrl({
        accountOrigin: siteConfig.accountUrl,
        allowedReturnOrigins: [siteConfig.providerUrl],
        returnTo: `${siteConfig.providerUrl}${returnPath}`,
      })
    )
  }
  return session
}
