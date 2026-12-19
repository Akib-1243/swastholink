import { redirect } from "next/navigation"
import type { ReactNode } from "react"
import { PatientShell } from "@/components/layout/patient-shell"
import { siteConfig } from "@/config/site"
import { requireAuth } from "@/lib/auth/require-auth"
import { getReturnPath } from "@/lib/auth/return-path"

export const dynamic = "force-dynamic"

export default async function Layout({
  children,
}: {
  readonly children: ReactNode
}) {
  const session = await requireAuth(await getReturnPath())
  const hasPatient = session.identity.participations.some(
    (p) => p.type === "patient" && p.verified
  )
  if (!hasPatient) {
    redirect(`${siteConfig.accountUrl}/onboarding/patient`)
  }

  return (
    <PatientShell
      user={{
        name: session.identity.displayName,
        email: session.identity.email ?? null,
        phoneNumber: null,
        image: null,
        role: "patient",
      }}
    >
      {children}
    </PatientShell>
  )
}
