import { VerificationReviewQueue } from "@/features/verification/components/verification-review-queue"

export default function OrganizationVerificationPage() {
  return (
    <VerificationReviewQueue
      title="Organization Verification Queue"
      description="Review healthcare organization verification submissions."
      subjectType="organization"
    />
  )
}
