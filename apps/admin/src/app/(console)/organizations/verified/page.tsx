import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { VerificationReviewQueue } from "@/features/verification"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const metadata: Metadata = { title: "Organizations: approved" }

export default async function OrganizationsVerifiedPage() {
  const session = await requireAdminAccess("/organizations/verified")
  if (!canPlatform(session, "verification.read.scoped")) notFound()
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Organizations: approved"
        description="Approved requests and whether each approval still stands."
      />
      <VerificationReviewQueue subjectType="organization" status="approved" />
    </Container>
  )
}
