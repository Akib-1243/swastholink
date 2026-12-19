import type { Metadata } from "next"
import { redirect } from "next/navigation"
import { RegisterForm } from "@/features/authentication"
import { getSession } from "@/lib/auth/session"
import { routes } from "@/lib/routes"

export const metadata: Metadata = { title: "Create account" }
export const dynamic = "force-dynamic"

export default async function RegisterPage() {
  const session = await getSession().catch(() => null)
  if (session) redirect(routes.account.overview)
  return <RegisterForm />
}
