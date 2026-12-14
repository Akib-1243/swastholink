import { redirect } from "next/navigation"
import { getSession } from "@/lib/auth/session"
import { routes } from "@/lib/routes"

export const dynamic = "force-dynamic"

export default async function AccountHomePage() {
  const session = await getSession()
  redirect(session ? routes.account.overview : routes.auth.login)
}
