import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { VerificationReviewQueue } from "@/features/verification"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Professionals: approved" }

export default async function ProfessionalsVerifiedPage() {
  const session = await requireAdminAccess("/professionals/verified")
  if (!canPlatform(session, "verification.read.scoped")) notFound()
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Professionals: approved"
        description="Approved requests and whether each approval still stands."
      />
      <VerificationReviewQueue subjectType="professional" status="approved" />
    </Container>
  )
}
