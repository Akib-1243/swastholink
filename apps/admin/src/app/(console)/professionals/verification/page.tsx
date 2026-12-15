import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import { notFound } from "next/navigation"
import { VerificationReviewQueue } from "@/features/verification"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function ProfessionalVerificationPage() {
  const session = await requireAdminAccess("/professionals/verification")
  if (!canPlatform(session, "verification.read.scoped")) notFound()
  return (
    <Container padding="none" className="max-w-5xl space-y-6 p-4 md:p-6">
      <PageHeader
        title="Professionals: verification history"
        description="Every request and its outcome."
      />
      <VerificationReviewQueue subjectType="professional" />
    </Container>
  )
}
