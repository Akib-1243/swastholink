import "server-only"
import { headers } from "next/headers"
import { getSession as resolveServerSession } from "@swastholink/auth/server"
import type { AuthSession, IdentitySummary } from "@swastholink/contracts"
import { env } from "@/config/env"

export async function getSession(): Promise<AuthSession | null> {
  const headerList = await headers()
  return resolveServerSession({
    cookieHeader: headerList.get("cookie"),
    apiUrl: process.env.API_INTERNAL_URL ?? env.apiUrl,
  })
}

export async function getIdentity(): Promise<IdentitySummary | null> {
  const session = await getSession()
  return session?.identity ?? null
}
