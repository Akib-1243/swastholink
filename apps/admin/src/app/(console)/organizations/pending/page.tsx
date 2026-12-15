import { canPlatform } from "@swastholink/permissions"
import { notFound } from "next/navigation"
import { VerificationReviewQueue } from "@/features/verification/components/verification-review-queue"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function OrganizationsPendingPage() {
  const session = await requireAdminAccess("/organizations/pending")
  if (!canPlatform(session, "verification.read.scoped")) notFound()
  return (
    <VerificationReviewQueue
      title="Organizations: awaiting review"
      description="Oldest requests first. You cannot decide your own request."
      subjectType="organization"
      status="submitted"
    />
  )
}
