import "server-only"
import { cache } from "react"
import { getSession as resolveServerSession } from "@swastholink/auth/server"
import type { AuthSession, IdentitySummary } from "@swastholink/contracts"
import { serverRequestOptions } from "@/lib/api/server"

export const getSession = cache(async (): Promise<AuthSession | null> => {
  return resolveServerSession(await serverRequestOptions())
})

export async function getIdentity(): Promise<IdentitySummary | null> {
  const session = await getSession()
  return session?.identity ?? null
}
