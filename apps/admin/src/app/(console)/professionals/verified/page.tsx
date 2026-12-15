import { canPlatform } from "@swastholink/permissions"
import { notFound } from "next/navigation"
import { VerificationReviewQueue } from "@/features/verification/components/verification-review-queue"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function ProfessionalsVerifiedPage() {
  const session = await requireAdminAccess("/professionals/verified")
  if (!canPlatform(session, "verification.read.scoped")) notFound()
  return (
    <VerificationReviewQueue
      title="Professionals: approved"
      description="Approved requests and whether each approval still stands."
      subjectType="professional"
      status="approved"
    />
  )
}
