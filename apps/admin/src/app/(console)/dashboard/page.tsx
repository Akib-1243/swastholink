import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { DashboardSummary } from "@/features/dashboard"
import { getVerificationSummary } from "@/features/dashboard/api/get-verification-summary"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Dashboard" }

export default async function DashboardPage() {
  const session = await requireAdminAccess("/dashboard")
  if (!canPlatform(session, "verification.read.scoped")) notFound()
  const summary = await getVerificationSummary()

  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Dashboard"
        description="Submitted verification work visible to your account."
      />
      <DashboardSummary summary={summary} />
    </Container>
  )
}
