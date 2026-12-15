import { canPlatform } from "@swastholink/permissions"
import { notFound } from "next/navigation"
import { VerificationReviewQueue } from "@/features/verification/components/verification-review-queue"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function ProfessionalsPendingPage() {
  const session = await requireAdminAccess("/professionals/pending")
  if (!canPlatform(session, "verification.read.scoped")) notFound()
  return (
    <VerificationReviewQueue
      title="Professionals: awaiting review"
      description="Oldest requests first. You cannot decide your own request."
      subjectType="professional"
      status="submitted"
    />
  )
}
