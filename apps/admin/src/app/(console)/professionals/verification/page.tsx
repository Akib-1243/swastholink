import { VerificationReviewQueue } from "@/features/verification/components/verification-review-queue"

export default function ProfessionalVerificationPage() {
  return (
    <VerificationReviewQueue
      title="Professional Verification Queue"
      description="Review submitted clinical credentials. Self-approval is enforced as forbidden by the API."
      subjectType="professional"
    />
  )
}
