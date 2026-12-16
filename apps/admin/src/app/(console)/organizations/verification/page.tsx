import { canPlatform } from "@swastholink/permissions"
import { Container } from "@swastholink/ui/components/container"
import { PageHeader } from "@swastholink/ui/components/page-header"
import type { Metadata } from "next"
import { notFound } from "next/navigation"
import { VerificationReviewQueue } from "@/features/verification"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export const metadata: Metadata = {
  title: "Organizations: verification history",
}

export default async function OrganizationVerificationPage() {
  const session = await requireAdminAccess("/organizations/verification")
  if (!canPlatform(session, "verification.read.scoped")) notFound()
  return (
    <Container size="full" padding="none" className="space-y-6">
      <PageHeader
        title="Organizations: verification history"
        description="Every request and its outcome."
      />
      <VerificationReviewQueue subjectType="organization" />
    </Container>
  )
}
