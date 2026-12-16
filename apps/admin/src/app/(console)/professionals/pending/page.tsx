import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { VerificationReviewQueue } from "@/features/verification"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Professionals: awaiting review" }

export default async function ProfessionalsPendingPage() {
  const session = await requireAdminAccess("/professionals/pending")
  if (!canPlatform(session, "verification.read.scoped")) notFound()
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Professionals: awaiting review"
        description="Oldest requests first. You cannot decide your own request."
      />
      <VerificationReviewQueue subjectType="professional" status="submitted" />
    </Container>
  )
}
