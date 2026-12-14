import type { ReactNode } from "react"
import { AuthShell } from "@/components/layout/auth-shell"
import { requireAuth } from "@/lib/auth/require-auth"
import { routes } from "@/lib/routes"

export const dynamic = "force-dynamic"

export default async function OnboardingLayout({
  children,
}: {
  readonly children: ReactNode
}) {
  await requireAuth(routes.onboarding.accountType)
  return <AuthShell>{children}</AuthShell>
}
