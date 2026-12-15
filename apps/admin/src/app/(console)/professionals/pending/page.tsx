import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { notFound } from "next/navigation"
import { VerificationReviewQueue } from "@/features/verification"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function ProfessionalsPendingPage() {
  const session = await requireAdminAccess("/professionals/pending")
  if (!canPlatform(session, "verification.read.scoped")) notFound()
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-6">
      <PageHeader
        title="Professionals: awaiting review"
        description="Oldest requests first. You cannot decide your own request."
      />
      <VerificationReviewQueue subjectType="professional" status="submitted" />
    </Container>
  )
}
