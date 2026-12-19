import type { Metadata } from "next"
import { Suspense } from "react"
import { LoginForm } from "@/features/authentication"
import { getSession } from "@/lib/auth/session"

export const metadata: Metadata = { title: "Sign in" }
export const dynamic = "force-dynamic"

export default async function LoginPage() {
  // An unreachable session service must not hide the sign-in form.
  const signedIn = await getSession().then(
    (session) => session !== null,
    () => false
  )
  return (
    <Suspense fallback={null}>
      <LoginForm signedIn={signedIn} />
    </Suspense>
  )
}
