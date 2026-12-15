import { canPlatform } from "@swastholink/permissions"
import { notFound } from "next/navigation"
import { VerificationReviewQueue } from "@/features/verification/components/verification-review-queue"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function OrganizationsVerifiedPage() {
  const session = await requireAdminAccess("/organizations/verified")
  if (!canPlatform(session, "verification.read.scoped")) notFound()
  return (
    <VerificationReviewQueue
      title="Organizations: approved"
      description="Approved requests and whether each approval still stands."
      subjectType="organization"
      status="approved"
    />
  )
}
