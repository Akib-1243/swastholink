import { canPlatform } from "@swastholink/permissions"
import { notFound } from "next/navigation"
import { VerificationReviewQueue } from "@/features/verification/components/verification-review-queue"
import { requireAdminAccess } from "@/lib/auth/require-auth"

export default async function ProfessionalVerificationPage() {
  const session = await requireAdminAccess("/professionals/verification")
  if (!canPlatform(session, "verification.read.scoped")) notFound()
  return (
    <VerificationReviewQueue
      title="Professionals: verification history"
      description="Every request and its outcome."
      subjectType="professional"
    />
  )
}
