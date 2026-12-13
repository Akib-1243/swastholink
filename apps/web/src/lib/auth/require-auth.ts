import "server-only"
import { notFound } from "next/navigation"
import { getSession } from "./session"
export async function requireAuth() {
  const session = await getSession()
  if (!session) notFound()
  return session
}
